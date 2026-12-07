<?php

namespace App\Models;

use App\Traits\BelongsToTenant;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ClinicalRecord extends Model
{
    use BelongsToTenant, HasUuids;

    protected static function booted(): void
    {
        static::updating(function () {
            throw new \RuntimeException('Clinical records are immutable and cannot be updated.');
        });

        static::deleting(function () {
            throw new \RuntimeException('Clinical records are immutable and cannot be deleted.');
        });
    }

    public $timestamps = false;

    const CREATED_AT = 'created_at';

    const UPDATED_AT = null;

    protected $fillable = [
        'id',
        'tenant_id',
        'patient_id',
        'author_id',
        'version',
        'supersedes_id',
        'session_date',
        'kind',
        'content_enc',
        'content_hash',
        'prev_hash',
        'key_version',
    ];

    protected $casts = [
        'session_date' => 'date',
        'created_at' => 'datetime',
    ];

    public function patient(): BelongsTo
    {
        return $this->belongsTo(Patient::class);
    }

    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'author_id');
    }

    public function supersedes(): BelongsTo
    {
        return $this->belongsTo(self::class, 'supersedes_id');
    }
}
