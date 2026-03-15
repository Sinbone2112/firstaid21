<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;

class AccidentReport extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'reporter_id',
        'accident_type',
        'description',
        'severity_level',
        'accident_date_time',
        'latitude',
        'longitude',
        'location_text',
        'photo_path',
        'video_path',
        'status',
    ];

    protected $casts = [
        'accident_date_time' => 'datetime',
        'latitude' => 'decimal:8',
        'longitude' => 'decimal:8',
    ];

    public function reporter(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reporter_id');
    }

    public function clinicalReview(): HasOne
    {
        return $this->hasOne(ClinicalReview::class);
    }

    public function emergencyDispatch(): HasOne
    {
        return $this->hasOne(EmergencyDispatch::class);
    }

    public function notifications(): HasMany
    {
        return $this->hasMany(Notification::class, 'notifiable_id')
            ->where('notifiable_type', self::class);
    }
}
