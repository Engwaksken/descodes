<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('email_settings', function (Blueprint $table) {
            $table->id();
            $table->string('smtp_host');
            $table->unsignedInteger('smtp_port')->default(587);
            $table->string('smtp_user')->nullable();
            $table->text('smtp_password')->nullable(); // stored encrypted via the model cast
            $table->string('smtp_secure', 20)->default('tls'); // 'tls', 'ssl', or '' for none
            $table->string('from_email');
            $table->string('from_name')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('email_settings');
    }
};
