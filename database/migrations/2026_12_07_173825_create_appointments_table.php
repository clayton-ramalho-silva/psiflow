<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('appointments', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('tenant_id');
            $table->uuid('patient_id')->nullable();
            $table->uuid('professional_id');
            $table->dateTime('starts_at');
            $table->dateTime('ends_at');
            $table->enum('modality', ['presencial', 'online'])->default('presencial');
            $table->enum('status', ['scheduled', 'confirmed', 'attended', 'cancelled', 'no_show', 'blocked'])->default('scheduled');
            $table->decimal('price', 10, 2)->nullable();
            $table->enum('reminder_channel', ['none', 'email', 'whatsapp', 'both'])->default('none');
            $table->dateTime('reminder_sent_at')->nullable();
            $table->uuid('clinical_record_id')->nullable();
            $table->text('cancellation_reason')->nullable();
            $table->dateTime('cancelled_at')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->foreign('tenant_id')->references('id')->on('tenants')->cascadeOnDelete();
            $table->foreign(['tenant_id', 'patient_id'])->references(['tenant_id', 'id'])->on('patients')->cascadeOnDelete();
            $table->foreign(['tenant_id', 'professional_id'])->references(['tenant_id', 'id'])->on('users')->restrictOnDelete();
            $table->foreign('clinical_record_id')->references('id')->on('clinical_records')->nullOnDelete();
            $table->unique(['tenant_id', 'id']);
            $table->index(['tenant_id', 'starts_at']);
            $table->index(['professional_id', 'starts_at', 'ends_at']);
            $table->index(['patient_id', 'starts_at']);
            $table->index(['status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('appointments');
    }
};
