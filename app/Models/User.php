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

    public function isCreditApproved(): bool
    {
        return $this->is_credit_approve === 'approved';
    }

    public function isCreditRevoked(): bool
    {
        return in_array($this->is_credit_approve, ['revoked', 'disabled'], true);
    }

    public function isCreditPending(): bool
    {
        return $this->is_credit_approve === 'pending';
    }

    public function isCreditRejected(): bool
    {
        return $this->is_credit_approve === 'rejected';
    }

    public function canRequestCreditApproval(): bool
    {
        return !$this->isCreditApproved() && !$this->isCreditPending() && !$this->isCreditRevoked();
    }

    public function hasCreditRevokeFlag(): bool
    {
        return !is_null($this->credit_revoked_at);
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
