<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('patients', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('tenant_id');
            $table->string('display_code', 20);
            $table->longText('name_enc');
            $table->longText('cpf_enc');
            $table->string('cpf_bidx', 64);
            $table->smallInteger('birth_year');
            $table->boolean('is_minor')->default(false);
            $table->longText('guardian_name_enc')->nullable();
            $table->integer('key_version');
            $table->timestamp('created_at')->useCurrent();
            $table->timestamp('archived_at')->nullable();

            $table->foreign('tenant_id')->references('id')->on('tenants')->cascadeOnDelete();
            $table->unique(['tenant_id', 'id']);
            $table->unique(['tenant_id', 'display_code']);
            $table->index(['tenant_id', 'cpf_bidx']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('patients');
    }
};
