<?php

namespace App\Models;

use App\Traits\BelongsToTenant;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Patient extends Model
{
    use BelongsToTenant, HasUuids;

    public $timestamps = false;

    protected $fillable = [
        'tenant_id',
        'display_code',
        'name_enc',
        'cpf_enc',
        'cpf_bidx',
        'email_enc',
        'phone_enc',
        'address_enc',
        'birth_year',
        'is_minor',
        'guardian_name_enc',
        'guardian_cpf_enc',
        'guardian_relation',
        'legal_basis',
        'key_version',
    ];

    protected $casts = [
        'is_minor' => 'boolean',
        'legal_basis' => 'string',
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
