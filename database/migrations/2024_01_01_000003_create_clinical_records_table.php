<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('clinical_records', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('tenant_id');
            $table->uuid('patient_id');
            $table->uuid('author_id');
            $table->integer('version')->default(1);
            $table->uuid('supersedes_id')->nullable();
            $table->date('session_date');
            $table->enum('kind', ['evolucao', 'anamnese', 'encaminhamento', 'encerramento']);
            $table->longText('content_enc');
            $table->string('content_hash', 64);
            $table->string('prev_hash', 64);
            $table->integer('key_version');
            $table->timestamp('created_at')->useCurrent();

            $table->foreign('tenant_id')->references('id')->on('tenants')->cascadeOnDelete();
            $table->foreign(['tenant_id', 'patient_id'])->references(['tenant_id', 'id'])->on('patients')->cascadeOnDelete();
            $table->foreign(['tenant_id', 'author_id'])->references(['tenant_id', 'id'])->on('users')->restrictOnDelete();
            $table->foreign('supersedes_id')->references('id')->on('clinical_records')->nullOnDelete();
            $table->unique(['tenant_id', 'id']);
            $table->index(['tenant_id', 'patient_id', 'session_date']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('clinical_records');
    }
};
