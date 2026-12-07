<?php

namespace App\Models;

use App\Traits\BelongsToTenant;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Document extends Model
{
    use BelongsToTenant, HasUuids;

    public $timestamps = false;

    const CREATED_AT = 'created_at';

    const UPDATED_AT = null;

    protected $fillable = [
        'tenant_id',
        'patient_id',
        'author_id',
        'type',
        'title',
        'content_enc',
        'devolutiva_realizada',
        'accepted_at',
        'accepted_ip_hash',
        'accepted_user_agent',
        'key_version',
    ];

    protected $casts = [
        'devolutiva_realizada' => 'boolean',
        'accepted_at' => 'datetime',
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
}
