<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('payments', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('tenant_id');
            $table->uuid('patient_id');
            $table->uuid('clinical_record_id')->nullable();
            $table->decimal('amount', 12, 2);
            $table->date('payment_date');
            $table->enum('payer_type', ['titular', 'dependente'])->default('titular');
            $table->longText('payer_name_enc')->nullable();
            $table->longText('payer_cpf_enc');
            $table->longText('beneficiary_cpf_enc')->nullable();
            $table->boolean('receipt_issued')->default(false);
            $table->integer('key_version')->default(1);
            $table->timestamp('created_at')->useCurrent();

            $table->foreign('tenant_id')->references('id')->on('tenants')->cascadeOnDelete();
            $table->foreign(['tenant_id', 'patient_id'])->references(['tenant_id', 'id'])->on('patients')->cascadeOnDelete();
            $table->index(['tenant_id', 'payment_date']);
            $table->index(['tenant_id', 'receipt_issued']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};
