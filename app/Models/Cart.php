<?php

namespace App\Models;

use Cviebrock\EloquentSluggable\Sluggable;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Cart extends Model
{
    use HasFactory;
    //use Sluggable;

    protected $guarded = [];
    protected $table = 'cart';

    public function product()
    {
        return $this->belongsTo(Product::class, 'productid');
    }

    /**
     * After login, Laravel migrates the session (new session id). Cart rows still use the old id.
     * Move / merge guest cart lines from $fromSessionId into $toSessionId.
     */
    public static function mergeGuestSessionInto(string $fromSessionId, string $toSessionId): void
    {
        if ($fromSessionId === '' || $toSessionId === '' || $fromSessionId === $toSessionId) {
            return;
        }

        $guestItems = self::where('sessionid', $fromSessionId)->get();

        foreach ($guestItems as $guest) {
            $existing = self::query()
                ->where('sessionid', $toSessionId)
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
