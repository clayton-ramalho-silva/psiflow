<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('patients', function (Blueprint $table) {
            $table->longText('email_enc')->nullable()->after('cpf_bidx');
            $table->longText('phone_enc')->nullable()->after('email_enc');
            $table->longText('address_enc')->nullable()->after('phone_enc');
            $table->longText('guardian_cpf_enc')->nullable()->after('guardian_name_enc');
            $table->string('guardian_relation', 50)->nullable()->after('guardian_cpf_enc');
            $table->enum('legal_basis', ['tutela', 'consentimento'])->default('tutela')->after('guardian_relation');
        });
    }

    public function down(): void
    {
        Schema::table('patients', function (Blueprint $table) {
            $table->dropColumn(['email_enc', 'phone_enc', 'address_enc', 'guardian_cpf_enc', 'guardian_relation', 'legal_basis']);
        });
    }
};
