<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CustomerCommunication extends Model
{
    use HasFactory;

    public const TYPE_COMMUNICATION = 'communication';
    public const TYPE_NOTE          = 'note';

    public const TYPES = [self::TYPE_COMMUNICATION, self::TYPE_NOTE];

    /** Spire `recordType` => local `type` */
    public const SPIRE_TYPE_MAP = [
        'MAIL' => self::TYPE_COMMUNICATION,
        'NOTE' => self::TYPE_NOTE,
    ];

    protected $table = 'customer_communications';

    protected $fillable = [
        'user_id',
        'spire_communication_id',
        'type',
        'subject',
        'body',
        'sent_by',
        'recipients',
        'email_id',
        'meta',
        'communicated_at',
        'created_by',
    ];

    protected $casts = [
        'recipients'      => 'array',
        'meta'            => 'array',
        'communicated_at' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function scopeOfType($query, string $type)
    {
        return $query->where('type', $type);
    }

    public function isFromSpire(): bool
    {
        return $this->spire_communication_id !== null;
    }
}
