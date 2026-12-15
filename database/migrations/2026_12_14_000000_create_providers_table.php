<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('providers', function (Blueprint $table) {
            $table->id();
            $table->string('business_name', 120);
            $table->string('contact_name', 100);
            $table->string('email')->unique();
            $table->timestamp('email_verified_at')->nullable();
            $table->string('password');
            $table->string('ssm_number', 30);
            $table->string('whatsapp', 20);
            $table->string('address', 500);
            $table->string('state', 40);
            $table->json('products')->nullable();
            $table->unsignedInteger('min_quantity')->nullable();
            $table->unsignedSmallInteger('lead_days')->nullable();
            $table->string('price_note', 200)->nullable();
            $table->boolean('is_available')->default(true);
            $table->string('status', 20)->default('pending')->index();
            $table->timestamp('approved_at')->nullable();
            $table->string('review_note', 300)->nullable();
            $table->rememberToken();
            $table->timestamps();
        });

        Schema::create('provider_password_reset_tokens', function (Blueprint $table) {
            $table->string('email')->primary();
            $table->string('token');
            $table->timestamp('created_at')->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('provider_password_reset_tokens');
        Schema::dropIfExists('providers');
    }
};
