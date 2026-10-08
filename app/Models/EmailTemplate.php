<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EmailTemplate extends Model
{
    use HasFactory;

    protected $table = 'email_templates';

    protected $fillable = [
        'code',
        'name',
        'category',
        'subject',
        'default_subject',
        'content',
        'default_content',
        'variables',
        'description',
        'is_active',
        'is_system',
        'last_updated_by',
    ];

    protected $casts = [
        'variables'  => 'array',
        'is_active'  => 'boolean',
        'is_system'  => 'boolean',
    ];

    /**
     * Categories dictionary for human-friendly display
     */
    public const CATEGORIES = [
        'auth'       => 'Authentication & Security',
        'account'    => 'Customer Accounts',
        'orders'     => 'Orders & Checkout',
        'quotes'     => 'Quotes & Inquiries',
        'service'    => 'Service & Support',
        'marketing'  => 'Marketing & Brochures',
        'admin'      => 'Admin Notifications',
        'general'    => 'General Notifications',
    ];

    /**
     * Badge styles by category
     */
    public const CATEGORY_BADGES = [
        'auth'       => 'badge-soft-danger',
        'account'    => 'badge-soft-primary',
        'orders'     => 'badge-soft-success',
        'quotes'     => 'badge-soft-info',
        'service'    => 'badge-soft-warning',
        'marketing'  => 'badge-soft-purple',
        'admin'      => 'badge-soft-dark',
        'general'    => 'badge-soft-secondary',
    ];

    /**
     * Get human readable category name
     */
    public function getCategoryNameAttribute(): string
    {
        return self::CATEGORIES[$this->category] ?? ucfirst($this->category);
    }

    /**
     * Get CSS badge class for category
     */
    public function getCategoryBadgeClassAttribute(): string
    {
        return self::CATEGORY_BADGES[$this->category] ?? 'badge-soft-secondary';
    }

    /**
     * Admin who last updated this template
     */
    public function updater()
    {
        return $this->belongsTo(Admin::class, 'last_updated_by');
    }

    /**
     * Ensure variables attribute is parsed cleanly as array of objects
     */
    public function getVariablesListAttribute(): array
    {
        if (is_array($this->variables)) {
            return $this->variables;
        }

        if (is_string($this->variables)) {
            $decoded = json_decode($this->variables, true);
            return is_array($decoded) ? $decoded : [];
        }

        return [];
    }

    /**
     * Scope for active templates
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Scope filter by category
     */
    public function scopeCategory($query, $category)
    {
        if (!empty($category) && $category !== 'all') {
            return $query->where('category', $category);
        }
        return $query;
    }
}
