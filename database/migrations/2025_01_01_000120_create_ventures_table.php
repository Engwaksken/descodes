<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ventures', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->unique()->constrained('users')->nullOnDelete();
            $table->foreignId('cohort_id')->nullable()->constrained('cohorts')->nullOnDelete();
            $table->string('name');
            $table->string('founder_name')->nullable();
            $table->string('email')->nullable();
            $table->string('phone')->nullable();
            $table->string('sector')->nullable();      // Agritech, EdTech, FinTech, HealthTech, ClimateTech, Creative...
            $table->string('stage')->nullable();        // Idea, Validation, Traction, Investment, Scale
            $table->string('website')->nullable();
            $table->string('logo')->nullable();
            $table->text('description')->nullable();
            $table->string('status', 20)->default('pending'); // pending | approved | rejected
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ventures');
    }
};
