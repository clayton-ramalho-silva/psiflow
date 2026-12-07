<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('plans', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('name');
            $table->string('slug')->unique();
            $table->decimal('price', 10, 2)->default(0);
            $table->integer('max_patients')->nullable();
            $table->text('description')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        \DB::table('plans')->insert([
            ['id' => (string) Str::uuid(), 'name' => 'Plano Semente', 'slug' => 'semente', 'price' => 0.00, 'max_patients' => 3, 'description' => 'Gratuito · até 3 pacientes', 'is_active' => true, 'created_at' => now(), 'updated_at' => now()],
            ['id' => (string) Str::uuid(), 'name' => 'Plano Profissional', 'slug' => 'profissional', 'price' => 129.00, 'max_patients' => null, 'description' => 'Profissional individual', 'is_active' => true, 'created_at' => now(), 'updated_at' => now()],
            ['id' => (string) Str::uuid(), 'name' => 'Plano Clínica', 'slug' => 'clinica', 'price' => 299.00, 'max_patients' => null, 'description' => 'Clínica multi-tenant', 'is_active' => true, 'created_at' => now(), 'updated_at' => now()],
        ]);
    }

    public function down(): void
    {
        Schema::dropIfExists('plans');
    }
};
