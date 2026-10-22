<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ServiceTicket extends Model
{
    use HasFactory;

    public $incrementing = false;
    protected $keyType = 'string';

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'id',
        'ticket_number',
        'service_user_id',
        'created_by',
        'reference_no',
        'customer_no',
        'contact_name',
        'phone',
        'phone_updates',
        'email',
        'company_name',
        'service_address',
        'location',
        'ship_to',
        'tracking_no',
        'tracking_company',
        'po_no',
        'work_order_no',
        'case_no',
        'subject',
        'description',
        'product_name',
        'manufacture',
        'serial_number',
        'file_path',
        'status',
        'assigned_to',
    ];

    /**
     * Boot the model to auto-generate UUID primary key.
     */
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($ticket) {
            if (empty($ticket->id)) {
                $ticket->id = (string) \Illuminate\Support\Str::uuid();
            }
        });
    }

    /**
     * Get Customer No attribute (falling back to reference_no if not set).
     */
    public function getCustomerNoAttribute($value)
    {
        return $value ?: ($this->attributes['reference_no'] ?? null);
    }

    /**
     * Get the user who owns the ticket.
     */
    public function user()
    {
        return $this->belongsTo(User::class, 'service_user_id');
    }

    /**
     * Get the assigned admin for the ticket.
     */
    public function assignedAdmin()
    {
        return $this->belongsTo(Admin::class, 'assigned_to');
    }

    /**
     * Get the responses for the ticket.
     */
    public function responses()
    {
        return $this->hasMany(ServiceTicketResponse::class, 'service_ticket_id')->orderBy('created_at', 'asc');
    }

    /**
     * Get the file path attribute.
     * Decodes the JSON string to an array. Handles legacy string paths for backward compatibility.
     *
     * @param string|null $value
     * @return array
     */
    public function getFilePathAttribute($value)
    {
        if (empty($value)) {
            return [];
        }

        $decoded = json_decode($value, true);
        if (is_array($decoded)) {
            return $decoded;
        }

        return [$value];
    }

    /**
     * Set the file path attribute.
     * JSON encodes the array before saving to database.
     *
     * @param array|string|null $value
     * @return void
     */
    public function setFilePathAttribute($value)
    {
        $this->attributes['file_path'] = is_array($value) ? json_encode($value) : $value;
    }
}
