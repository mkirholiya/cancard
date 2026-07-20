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
