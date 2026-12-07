<?php

namespace App\Events;

use App\Models\ClinicalRecord;
use App\Models\User;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class ClinicalRecordCreated
{
    use Dispatchable, SerializesModels;

    public function __construct(
        public ClinicalRecord $record,
        public User $author,
    ) {
    }
}
