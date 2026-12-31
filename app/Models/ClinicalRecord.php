<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ClinicalRecord extends Model
{
    use HasFactory;

    public const STATUS_PLANNED = 'planned';

    public const STATUS_COMPLETED = 'completed';

    protected $fillable = [
        'provider_id',
        'patient_id',
        'tooth_number',
        'title',
        'diagnosis',
        'status',
        'performed_at',
        'amount',
        'notes',
    ];

    protected function casts(): array
    {
        return ['performed_at' => 'date', 'amount' => 'decimal:2'];
    }

    public function provider(): BelongsTo
    {
        return $this->belongsTo(User::class, 'provider_id');
    }

    public function patient(): BelongsTo
    {
        return $this->belongsTo(Patient::class);
    }
}
