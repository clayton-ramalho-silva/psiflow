<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Tenant extends Model
{
    use HasUuids;

    public $timestamps = false;

    protected $fillable = [
        'name',
        'profile_type',
        'plan',
    ];

    protected $casts = [
        'created_at' => 'datetime',
    ];

    public function users(): HasMany
    {
        return $this->hasMany(User::class);
    }

    public function isPsicologa(): bool
    {
        return $this->profile_type === 'psicologa';
    }

    public function isPsicanalista(): bool
    {
        return $this->profile_type === 'psicanalista';
    }
}
