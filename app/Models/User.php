<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Fortify\TwoFactorAuthenticatable;
use Laravel\Jetstream\HasProfilePhoto;
use Laravel\Sanctum\HasApiTokens;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Permission\Traits\HasRoles;
use DB;

class User extends Authenticatable
{
    use HasApiTokens;
    use HasFactory;
    use HasProfilePhoto;
    use Notifiable;
    use TwoFactorAuthenticatable;
    use SoftDeletes;
    use HasRoles;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'website',
        'status',
        'actionstatus',

        'customer_id',
        'customerno',
        'account_type',
        'name',
        'posttitle',
        'phoneno',
        'company',
        'email',
        'password',
        'temporary_password_expires_at',
        'must_reset_password',
        'currency',
        'terms_check',
        'marketing_check',
        'is_credit_approve',
        'credit_revoked_at',
        'last_login',
        'parent_name',
        'segment',
        'target_product',
        'plan_notes',
        'products_sold',
        'city',
        'province',
        'spire_salesperson',
        'salesperson_code',
        'spire_last_invoice',
    ];

    public function salesperson()
    {
        return $this->belongsTo(Admin::class, 'salesperson_code', 'salesperson_code');
    }

    /**
     * Admins that have a salesperson code only see customers carrying that code,
     * in addition to whatever permissions they were granted. Superadmins and
     * admins without a code are not restricted.
     */
    public function scopeVisibleToAdmin($query, $admin)
    {
        if ($admin instanceof Admin && !$admin->hasRole('superadmin')) {
            $code = trim((string) $admin->salesperson_code);
            if ($code !== '') {
                $query->where('users.salesperson_code', $code);
            }
        }

        return $query;
    }

    /**
     * The attributes that should be hidden for arrays.
     *
     * @var array
     */
    protected $hidden = [
        'password',
        'remember_token',
        'two_factor_recovery_codes',
        'two_factor_secret',
    ];

    /**
     * The attributes that should be cast to native types.
     *
     * @var array
     */
    protected $casts = [
        'email_verified_at'              => 'datetime',
        'credit_revoked_at'              => 'datetime',
        'temporary_password_expires_at'  => 'datetime',
        'last_login'                     => 'datetime',
    ];

    /**
     * Check if the user's temporary password has expired.
     * If temporary_password_expires_at is null/empty, password does not expire.
     */
    public function hasExpiredTemporaryPassword(): bool
    {
        return $this->temporary_password_expires_at !== null
            && now()->greaterThan($this->temporary_password_expires_at);
    }

    /**
     * Check if user currently has an active temporary password that has not expired.
     */
    public function hasActiveTemporaryPassword(): bool
    {
        return $this->temporary_password_expires_at !== null
            && now()->lessThanOrEqualTo($this->temporary_password_expires_at);
    }

    /**
     * Check if user is eligible for a temporary password reminder (remaining time is 3 days or 2 days).
     * Returns remaining days (3 or 2) if eligible, or null if not eligible.
     */
    public function getPasswordExpiryReminderDaysRemaining(): ?int
    {
        if (!$this->hasActiveTemporaryPassword()) {
            return null;
        }

        $nowDate = now()->startOfDay();
        $expiryDate = $this->temporary_password_expires_at->copy()->startOfDay();
        $daysRemaining = (int) $nowDate->diffInDays($expiryDate, false);

        // Check if temporary_password_expires_at remaining time is 3 days or 2 days
        if ($daysRemaining === 3 || $daysRemaining === 2) {
            return $daysRemaining;
        }

        return null;
    }

    /**
     * Mark password as permanent and remove temporary password expiration.
     */
    public function markPasswordAsPermanent(): void
    {
        $this->temporary_password_expires_at = null;
        $this->save();
    }

    /**
     * Send password reset link for newly created accounts by admin.
     */
    public function sendNewAccountSetPasswordNotification(): void
    {
        $token = \Password::createToken($this);
        $this->notify(new \App\Notifications\NewAccountSetPasswordNotification($this, $token));
    }

    /**
     * Relationship to CreditApproval (1-to-1: one user can have only single credit approvals row)
     */
    public function creditApproval()
    {
        return $this->hasOne(CreditApproval::class, 'user_id');
    }

    public function getCreditStatusAttribute(): string
    {
        return $this->creditApproval ? ($this->creditApproval->status ?? 'none') : 'none';
    }

    public function isCreditApproved(): bool
    {
        if ($this->is_credit_approve === 'approved') {
            return true;
        }
        $credit = $this->creditApproval;
        return $credit ? $credit->isApproved() : false;
    }

    public function isCreditRevoked(): bool
    {
        $credit = $this->creditApproval;
        return $credit ? $credit->isRevoked() : false;
    }

    public function isCreditPending(): bool
    {
        $credit = $this->creditApproval;
        return $credit ? $credit->isPending() : false;
    }

    public function isCreditRejected(): bool
    {
        $credit = $this->creditApproval;
        return $credit ? $credit->isRejected() : false;
    }

    public function canRequestCreditApproval(): bool
    {
        $credit = $this->creditApproval;
        if (!$credit || $credit->isNone()) {
            return true;
        }
        return !$credit->isApproved() && !$credit->isPending() && !$credit->isRevoked();
    }

    public function hasCreditRevokeFlag(): bool
    {
        $credit = $this->creditApproval;
        return $credit ? $credit->hasRevokeFlag() : false;
    }

    /**
     * The accessors to append to the model's array form.
     *
     * @var array
     */
    protected $appends = [
        'profile_photo_url',
    ];
    public function getId()
    {
      return $this->id;
    }

    protected function findCustomerId($customer_id){
        return $data = User::where('customer_id',$customer_id)->get();
    }

    protected function userListWithLastOrder(){
        return $data = DB::select('SELECT *,(select id from orders where user_id=users.id order by id DESC LIMIT 1) as order_id FROM `users` order by id DESC');
    }

    public function addresses()
    {
        return $this->hasMany(Address::class);
    }

    /**
     * Contacts imported from Spire (name, phone, cell, fax, email, contact type).
     */
    public function contacts()
    {
        return $this->hasMany(CustomerContact::class);
    }

    public function orders()
    {
        return $this->hasMany(Order::class);
    }

    public function applications()
    {
        return $this->belongsToMany(Application::class, 'user_application')->withTimestamps();
    }

    public function devices()
    {
        return $this->hasMany(UserDevice::class);
    }

    public function carts()
    {
        return $this->hasMany(Cart::class, 'userid');
    }
}


