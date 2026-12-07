<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProfessionalProfile extends Model
{
    protected $fillable = [
        'tenant_id',
        'slug',
        'user_id',
        'approach',
        'crp_number',
        'bio',
        'whatsapp',
        'instagram',
        'photo_path',
        'calculated_session_price',
    ];

    protected $casts = [
        'calculated_session_price' => 'decimal:2',
    ];

    public function tenant(): BelongsTo
    {
        return $this->belongsTo(Tenant::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
