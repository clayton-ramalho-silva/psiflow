<?php

namespace App\Models;

use App\Traits\BelongsToTenant;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Patient extends Model
{
    use HasUuids, BelongsToTenant;

    public $timestamps = false;

    protected $fillable = [
        'tenant_id',
        'display_code',
        'name_enc',
        'cpf_enc',
        'cpf_bidx',
        'birth_year',
        'is_minor',
        'guardian_name_enc',
        'key_version',
    ];

    protected $casts = [
        'is_minor' => 'boolean',
        'created_at' => 'datetime',
        'archived_at' => 'datetime',
    ];

    public function clinicalRecords(): HasMany
    {
        return $this->hasMany(ClinicalRecord::class);
    }

    public function privateNotes(): HasMany
    {
        return $this->hasMany(PrivateNote::class);
    }
}
