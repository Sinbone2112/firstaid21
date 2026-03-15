<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ClinicalReview extends Model
{
    protected $fillable = [
        'accident_report_id',
        'healthcare_professional_id',
        'clinical_statement',
        'medical_guidance',
    ];

    public function accidentReport(): BelongsTo
    {
        return $this->belongsTo(AccidentReport::class);
    }

    public function healthcareProfessional(): BelongsTo
    {
        return $this->belongsTo(User::class, 'healthcare_professional_id');
    }
}
