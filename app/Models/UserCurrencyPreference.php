<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UserCurrencyPreference extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'currency_id',
    ];

    /**
     * Get the user that owns the currency preference.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the currency that belongs to the preference.
     */
    public function currency()
    {
        return $this->belongsTo(Currency::class);
    }

    /**
     * Set currency preference for a user.
     *
     * @param int $userId
     * @param int $currencyId
     * @return static
     */
    public static function setPreference($userId, $currencyId)
    {
        return self::updateOrCreate(
            ['user_id' => $userId],
            ['currency_id' => $currencyId]
        );
    }

    /**
     * Get currency preference for a user.
     *
     * @param int $userId
     * @return Currency|null
     */
    public static function getPreference($userId)
    {
        $preference = self::where('user_id', $userId)->first();
        return $preference ? $preference->currency : null;
    }
}
