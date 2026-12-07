<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('documents', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('tenant_id');
            $table->uuid('patient_id')->nullable();
            $table->uuid('author_id');
            $table->string('type');
            $table->string('title');
            $table->longText('content_enc')->nullable();
            $table->boolean('devolutiva_realizada')->default(false);
            $table->timestamp('accepted_at')->nullable();
            $table->string('accepted_ip_hash', 64)->nullable();
            $table->text('accepted_user_agent')->nullable();
            $table->integer('key_version')->default(1);
            $table->timestamp('created_at')->useCurrent();

            $table->foreign('tenant_id')->references('id')->on('tenants')->cascadeOnDelete();
            $table->foreign('patient_id')->references('id')->on('patients')->nullOnDelete();
            $table->foreign(['tenant_id', 'author_id'])->references(['tenant_id', 'id'])->on('users')->restrictOnDelete();
            $table->index(['tenant_id', 'type']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('documents');
    }
};
