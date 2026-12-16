<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('contact_submissions', function (Blueprint $table) {
            $table->id();
            $table->string('type', 50)->index();
            $table->string('name');
            $table->string('email');
            $table->string('phone', 60)->nullable();
            $table->string('organization')->nullable();
            $table->string('subject')->nullable();
            $table->text('message')->nullable();
            $table->json('extra')->nullable();
            $table->string('status', 30)->default('new')->index();
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('contact_submissions');
    }
};
