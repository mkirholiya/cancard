<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ServiceTicket extends Model
{
    use HasFactory;

    protected $table = 'service_tickets';

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'ticket_number',
        'service_user_id',
        'contact_name',
        'phone',
        'phone_updates',
        'email',
        'company_name',
        'service_address',
        'subject',
        'description',
        'product_name',
        'serial_number',
        'file_path',
        'status',
    ];

    /**
     * Get the user who owns the ticket.
     */
    public function user()
    {
        return $this->belongsTo(ServiceUser::class, 'service_user_id');
    }

    /**
     * Get the responses for the ticket.
     */
    public function responses()
    {
        return $this->hasMany(ServiceTicketResponse::class, 'service_ticket_id')->orderBy('created_at', 'asc');
    }
}
