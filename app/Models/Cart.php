<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;

class Cart extends Model
{
    use HasFactory;

    protected $guarded = [];
    protected $table = 'cart';

    public function product()
    {
        return $this->belongsTo(Product::class, 'productid');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'userid');
    }

    /**
     * Scope to find cart items for the given user or current authenticated user / session.
     * When authenticated, this returns all items belonging to the user across any device,
     * plus any guest items from the current session that haven't been claimed yet.
     */
    public function scopeForUserOrSession($query, ?int $userId = null, ?string $sessionId = null)
    {
        $userId = $userId ?? (Auth::check() ? Auth::id() : null);
        $sessionId = $sessionId ?? Session::getId();

        if ($userId) {
            return $query->where(function ($q) use ($userId, $sessionId) {
                $q->where('userid', $userId);
                if (!empty($sessionId)) {
                    $q->orWhere(function ($sub) use ($sessionId) {
                        $sub->where('sessionid', $sessionId)
                            ->whereNull('userid');
                    });
                }
            });
        }

        if (!empty($sessionId)) {
            return $query->where('sessionid', $sessionId)->whereNull('userid');
        }

        return $query->whereRaw('1 = 0');
    }

    /**
     * Check if a specific cart item belongs to the given user or session.
     */
    public static function userOwnsItem($cartItem, ?int $userId = null, ?string $sessionId = null): bool
    {
        if (!$cartItem) {
            return false;
        }

        $userId = $userId ?? (Auth::check() ? Auth::id() : null);
        $sessionId = $sessionId ?? Session::getId();

        if ($userId && !empty($cartItem->userid) && (int) $cartItem->userid === (int) $userId) {
            return true;
        }

        return !empty($sessionId) && (string) $cartItem->sessionid === (string) $sessionId;
    }

    /**
     * Sync any unassigned guest cart items in $sessionId to $userId, merging duplicates.
     */
    public static function syncSessionCartToUser(int $userId, ?string $sessionId = null): void
    {
        $sessionId = $sessionId ?? Session::getId();
        if (!$userId || empty($sessionId)) {
            return;
        }

        $guestLines = self::where('sessionid', $sessionId)
            ->where(function ($q) use ($userId) {
                $q->whereNull('userid')->orWhere('userid', '!=', $userId);
            })
            ->get();

        if ($guestLines->isEmpty()) {
            return;
        }

        foreach ($guestLines as $guest) {
            self::mergeOrClaimGuestLine($guest, $userId, $sessionId);
        }
    }

    /**
     * After login or session migration, merge guest cart rows from $fromSessionId
     * into $toSessionId and associate them with $userId.
     * Also updates user cart rows to point to $toSessionId.
     */
    public static function mergeGuestSessionInto(string $fromSessionId, string $toSessionId, ?int $userId = null): void
    {
        $userId = $userId ?? (Auth::check() ? Auth::id() : null);

        $sessionIds = array_filter(array_unique([$fromSessionId, $toSessionId]));

        if ($userId) {
            if (!empty($sessionIds)) {
                $guestItems = self::whereIn('sessionid', $sessionIds)
                    ->where(function ($q) use ($userId) {
                        $q->whereNull('userid')->orWhere('userid', '!=', $userId);
                    })
                    ->get();

                foreach ($guestItems as $guest) {
                    self::mergeOrClaimGuestLine($guest, $userId, $toSessionId);
                }
            }

            // Sync user's existing cart rows to the current session ID
            if (!empty($toSessionId)) {
                self::where('userid', $userId)->update(['sessionid' => $toSessionId]);
            }
        } else {
            // Guest-to-guest session migration (e.g. CSRF / session rotation)
            if ($fromSessionId === '' || $toSessionId === '' || $fromSessionId === $toSessionId) {
                return;
            }

            $guestItems = self::where('sessionid', $fromSessionId)->whereNull('userid')->get();
            foreach ($guestItems as $guest) {
                $existing = self::query()
                    ->where('sessionid', $toSessionId)
                    ->whereNull('userid')
                    ->where('productid', $guest->productid)
                    ->where(function ($q) use ($guest) {
                        $opt = $guest->optionid;
                        if ($opt === null || $opt === '') {
                            $q->whereNull('optionid')->orWhere('optionid', '');
                        } else {
                            $q->where('optionid', $opt);
                        }
                    })
                    ->where(function ($q) use ($guest) {
                        $acc = $guest->accessories_json;
                        if ($acc === null || $acc === '') {
                            $q->whereNull('accessories_json')->orWhere('accessories_json', '');
                        } else {
                            $q->where('accessories_json', $acc);
                        }
                    })
                    ->first();

                if ($existing) {
                    $existing->update(['qty' => (int) $existing->qty + (int) $guest->qty]);
                    $guest->delete();
                } else {
                    $guest->update(['sessionid' => $toSessionId]);
                }
            }
        }
    }

    /**
     * Helper to merge a single guest cart line into a user's account cart, or assign it to the user.
     */
    private static function mergeOrClaimGuestLine(self $guest, int $userId, string $sessionId): void
    {
        $existing = self::query()
            ->where('userid', $userId)
            ->where('productid', $guest->productid)
            ->where(function ($q) use ($guest) {
                $opt = $guest->optionid;
                if ($opt === null || $opt === '') {
                    $q->whereNull('optionid')->orWhere('optionid', '');
                } else {
                    $q->where('optionid', $opt);
                }
            })
            ->where(function ($q) use ($guest) {
                $acc = $guest->accessories_json;
                if ($acc === null || $acc === '') {
                    $q->whereNull('accessories_json')->orWhere('accessories_json', '');
                } else {
                    $q->where('accessories_json', $acc);
                }
            })
            ->where('id', '!=', $guest->id)
            ->first();

        if ($existing) {
            $existing->update([
                'qty' => (int) $existing->qty + (int) $guest->qty,
                'sessionid' => $sessionId ?: $existing->sessionid,
            ]);
            $guest->delete();
        } else {
            $guest->update([
                'userid' => $userId,
                'sessionid' => $sessionId ?: $guest->sessionid,
            ]);
        }
    }

    /**
     * Clear cart for the given user or session (used after checkout / payment / clear cart).
     */
    public static function clearForUserOrSession(?int $userId = null, ?string $sessionId = null): void
    {
        $userId = $userId ?? (Auth::check() ? Auth::id() : null);
        $sessionId = $sessionId ?? Session::getId();

        if ($userId) {
            self::where('userid', $userId)->delete();
        }

        if (!empty($sessionId)) {
            self::where('sessionid', $sessionId)->delete();
        }
    }
}

