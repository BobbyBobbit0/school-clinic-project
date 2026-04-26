<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Prescription extends Model
{
    protected $fillable = [
        'student_id',
        'consultation_request_id',
        'medication_name',
        'dosage',
        'frequency',
        'duration_days',
        'instructions',
        'notes',
        'prescribed_at',
    ];

    protected $casts = [
        'prescribed_at' => 'datetime',
    ];

    public function student(): BelongsTo
    {
        return $this->belongsTo(User::class, 'student_id');
    }

    public function consultationRequest(): BelongsTo
    {
        return $this->belongsTo(ConsultationRequest::class, 'consultation_request_id');
    }
}
