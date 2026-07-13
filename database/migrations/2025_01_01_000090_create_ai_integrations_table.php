<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ai_integrations', function (Blueprint $table) {
            $table->id();
            $table->string('name');                 // friendly label, e.g. "Production OpenAI"
            $table->string('provider');              // 'openai' | 'anthropic' | 'gemini' | 'custom'
            $table->text('api_key');                 // stored encrypted via the model cast
            $table->string('api_endpoint')->nullable(); // required for 'custom', optional override otherwise
            $table->string('model')->nullable();     // e.g. gpt-4o-mini, claude-sonnet-5, gemini-1.5-flash
            $table->boolean('is_active')->default(false);
            $table->text('notes')->nullable();
            $table->timestamp('last_tested_at')->nullable();
            $table->string('last_test_result')->nullable(); // 'success' | 'failed'
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ai_integrations');
    }
};
