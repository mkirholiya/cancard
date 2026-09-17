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
        'username',
        'phoneno',
        'company',
        'email',
        'password',
        'currency',
        'terms_check',
        'marketing_check',
        'is_credit_approve',
        'credit_revoked_at',
    ];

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
        'email_verified_at'  => 'datetime',
        'credit_revoked_at'  => 'datetime',
    ];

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

    public function orders()
    {
        return $this->hasMany(Order::class);
    }

    public function applications()
    {
        return $this->belongsToMany(Application::class, 'user_application')->withTimestamps();
    }

}
