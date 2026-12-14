<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Lead extends Model
{
    public const TYPE_WHOLESALE = 'wholesale';
    public const TYPE_HOTEL = 'hotel';
    public const TYPE_CONTACT = 'contact';
    public const TYPE_QUOTATION = 'quotation';

    public const STATUS_NEW = 'new';
    public const STATUS_IN_PROGRESS = 'in_progress';
    public const STATUS_CLOSED = 'closed';

    protected $fillable = [
        'type',
        'company',
        'name',
        'email',
        'phone',
        'business_type',
        'volume',
        'properties_count',
        'rooms_count',
        'message',
        'status',
        'assigned_to',
    ];

    public function assignee(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }
}
