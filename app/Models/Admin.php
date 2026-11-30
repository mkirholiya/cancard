<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Str;
use Laravel\Fortify\TwoFactorAuthenticatable;
use Laravel\Jetstream\HasProfilePhoto;
use Laravel\Sanctum\HasApiTokens;
use Spatie\Permission\Traits\HasRoles;

class Admin extends Authenticatable implements MustVerifyEmail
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
        'pending_email',
        'password',
        'status',
        'must_reset_password',
        'salesperson_code',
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
        'must_reset_password' => 'boolean',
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
     * Superadmins and users holding the "admin" role can see and manage
     * every service ticket (view, edit, reply, assign / re-assign).
     * Other sub-admins only see tickets assigned to them.
     *
     * @return bool
     */
    public function canManageAllServiceTickets()
    {
        return $this->hasAnyRole(['superadmin', 'admin', 'Admin']);
    }

    /**
     * Customers carrying this admin's Spire salesperson code.
     */
    public function customers()
    {
        return $this->hasMany(User::class, 'salesperson_code', 'salesperson_code');
    }

    /**
     * Send the admin-specific password reset notification.
     *
     * @param  string  $token
     * @return void
     */
    public function sendPasswordResetNotification($token)
    {
        $this->notify(new \App\Notifications\AdminResetPasswordNotification($token));
    }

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

        $permissionRouteMap = [
            'admin.dashboard.index' => 'admin.dashboard',
            'admin.vendors.index' => 'allvendors',
            'admin.products.index' => 'allproduct',
            'admin.productcategories.index' => 'allcategory',
            'admin.productcategory.index' => 'allcategory',
            'admin.applications.index' => 'allapplications',
            'admin.application.index' => 'allapplications',
            'admin.product-pricing.import' => 'productpricingimport',
            'admin.customers.index' => 'allcustomers',
            'admin.credit-approvals.index' => 'admin.credit-approvals.index',
            'admin.customertype.index' => 'allcustomertypes',
            'admin.customer-import.import' => 'customerimport',
            'admin.customer-pricing.import' => 'customerpricingimport',
            'admin.service-tickets.index' => 'admin.service-tickets.index',
            'admin.orders.index' => 'adminorders',
            'admin.refunds.index' => 'admin.refunds.index',
            'admin.quotes.index' => 'adminmyquotes',
            'admin.coupons.index' => 'admin.coupons.index',
            'admin.brochure-requests.index' => 'admin.brochure.requests',
            'admin.blog.index' => 'allnews',
            'admin.blogcategory.index' => 'allblogcategory',
            'admin.productadvice.index' => 'admin.productadvice.index',
            'admin.homepage-sliders.index' => 'allhomepagesliders',
            'admin.reviews.index' => 'admin.reviews.index',
            'admin.testimonials.index' => 'admin.testimonials.index',
            'admin.subscribers.index' => 'admin.subscribers.index',
            'admin.email-templates.index' => 'admin.email-templates.index',
            'admin.admins.index' => 'admin.admins.index',
            'admin.admins.create' => 'admin.admins.create',
            'admin.roles.index' => 'admin.roles.index',
            'admin.roles.create' => 'admin.roles.create',
            'admin.permissions.index' => 'admin.permissions.index',
            'admin.currencies.index' => 'admin.currencies.index',
            'admin.order-statuses.index' => 'admin.order-statuses.index',
            'admin.settings.index' => 'admin.settings.index',
        ];

        $assignedPermissionNames = $this->getAllPermissions()->pluck('name')->all();

        // Check in sidebar order first
        foreach ($permissionRouteMap as $permName => $routeName) {
            if (in_array($permName, $assignedPermissionNames, true) && Route::has($routeName)) {
                return route($routeName);
            }
        }

        // Fallback for any custom .index permission matching a route name
        foreach ($assignedPermissionNames as $permName) {
            if (Str::endsWith($permName, '.index') && Route::has($permName)) {
                return route($permName);
            }
        }

        // Fallback to dashboard
        return route('admin.dashboard');
    }
}
