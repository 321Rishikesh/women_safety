<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Model;

class Report extends Model
{
    protected $fillable = [
        'title',
        'description',
        'incident_type',
        'location_text',
        'latitude',
        'longitude',
        'occurred_at',
        'severity',
        'anonymous',
        'contact_email',
        'status',
        'reviewed_by',
        'reviewed_at',
        'moderator_note',
        'upvotes',
    ];

    protected $casts = [
        'occurred_at' => 'datetime',
        'reviewed_at' => 'datetime',
        'anonymous' => 'boolean',
        'latitude' => 'float',
        'longitude' => 'float',
    ];

    public function reviewer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }
}
