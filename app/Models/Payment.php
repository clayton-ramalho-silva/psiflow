<?php

namespace App\Models;

use App\Traits\BelongsToTenant;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Payment extends Model
{
    use BelongsToTenant, HasUuids;

    public $timestamps = false;

    const CREATED_AT = 'created_at';

    const UPDATED_AT = null;

    protected $fillable = [
        'id',
        'tenant_id',
        'patient_id',
        'clinical_record_id',
        'amount',
        'payment_date',
        'payer_type',
        'status',
        'paid_at',
        'payer_name_enc',
        'payer_cpf_enc',
        'beneficiary_cpf_enc',
        'receipt_issued',
        'key_version',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'payment_date' => 'date',
        'status' => 'string',
        'paid_at' => 'datetime',
        'receipt_issued' => 'boolean',
        'created_at' => 'datetime',
    ];

    public function patient(): BelongsTo
    {
        return $this->belongsTo(Patient::class);
    }

    public function tenant(): BelongsTo
    {
        return $this->belongsTo(Tenant::class);
    }
}
