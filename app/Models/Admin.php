<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Fortify\TwoFactorAuthenticatable;
use Laravel\Jetstream\HasProfilePhoto;
use Laravel\Sanctum\HasApiTokens;
use Spatie\Permission\Traits\HasRoles;

class Admin extends Authenticatable
{
    use HasApiTokens;
    use HasFactory;
    use HasProfilePhoto;
    use Notifiable;
    use TwoFactorAuthenticatable;
    use HasRoles;

    protected $guard_name = 'admin';

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'status',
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
        'email_verified_at' => 'datetime',
    ];

    /**
     * The accessors to append to the model's array form.
     *
     * @var array
     */
    protected $appends = [
        'profile_photo_url',
    ];

    /**
     * Get default redirect URL for admin based on assigned permissions.
     * SuperAdmins always go to the dashboard.
     * Sub-admins are redirected to the first page they have access to.
     *
     * @return string
     */
    public function getRedirectUrl()
    {
        // Super admins always land on the dashboard
        if ($this->hasRole('superadmin')) {
            return route('admin.dashboard');
        }

        // Ordered map of permission -> route name
        // The first permission the user holds will be used as their landing page
        $permissionRouteMap = [
            'admin.dashboard.index'       => 'admin.dashboard',
            'admin.service-tickets.index' => 'admin.service-tickets.index',
            'admin.orders.index'          => 'adminorders',
            'admin.quotes.index'          => 'adminmyquotes',
            'admin.products.index'        => 'allproduct',
            'admin.productcategory.index' => 'allcategory',
            'admin.application.index'     => 'allapplications',
            'admin.products.import'       => 'productpricingimport',
            'admin.customers.index'       => 'allcustomers',
            'admin.customertype.index'    => 'allcustomertypes',
            'admin.customers.import'      => 'customerimport',
            'admin.coupons.index'         => 'admin.coupons.index',
            'admin.blog.index'            => 'allnews',
            'admin.blogcategory.index'    => 'allblogcategory',
            'admin.productadvice.index'   => 'admin.productadvice.index',
            'admin.reviews.index'         => 'admin.reviews.index',
            'admin.testimonials.index'    => 'admin.testimonials.index',
            'admin.subscribers.index'     => 'admin.subscribers.index',
            'admin.admins.index'          => 'admin.admins.index',
            'admin.roles.index'           => 'admin.roles.index',
            'admin.permissions.index'     => 'admin.permissions.index',
            'admin.settings.index'        => 'admin.settings.index',
            'admin.currencies.index'      => 'admin.currencies.index',
            'admin.order-statuses.index'  => 'admin.order-statuses.index',
        ];

        foreach ($permissionRouteMap as $permission => $routeName) {
            if ($this->can($permission)) {
                try {
                    return route($routeName);
                } catch (\Exception $e) {
                    continue;
                }
            }
        }

        // Fallback to dashboard if no permission route resolved
        return route('admin.dashboard');
    }
}
