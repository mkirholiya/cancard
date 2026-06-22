<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ServiceTicketResponse extends Model
{
    use HasFactory;

    protected $table = 'service_ticket_responses';

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'service_ticket_id',
        'sender_type',
        'sender_id',
        'sender_name',
        'message',
        'file_path',
    ];

    /**
     * Get the ticket that owns the response.
     */
    public function ticket()
    {
        return $this->belongsTo(ServiceTicket::class, 'service_ticket_id');
    }
}
