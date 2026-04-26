<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ConsultationRequest extends Model
{
    protected $fillable = [
        'student_id',
        'status',
        'urgency',
        'wait_minutes',
        'symptoms',
        'notes',
        'processed_at',
        'requires_followup',
    ];

    protected $casts = [
        'processed_at' => 'datetime',
    ];

    public function student(): BelongsTo
    {
        return $this->belongsTo(User::class, 'student_id');
    }

    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    public function scopeUrgent($query)
    {
        return $query->where('urgency', 'urgent');
    }

    public function scopeProcessedToday($query)
    {
        return $query->whereDate('processed_at', today());
    }
}
