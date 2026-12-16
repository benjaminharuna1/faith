<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('donations', function (Blueprint $table) {
            $table->id();
            $table->string('reference', 100)->unique();
            $table->string('name');
            $table->string('email');
            $table->string('phone', 60)->nullable();
            $table->decimal('amount', 12, 2);
            $table->string('currency', 10)->default('NGN');
            $table->string('channel', 30)->default('bank_transfer')->index();
            $table->string('status', 30)->default('pending')->index();
            $table->string('purpose')->nullable();
            $table->text('message')->nullable();
            $table->string('paystack_reference', 100)->nullable()->index();
            $table->string('paystack_transaction_id', 100)->nullable();
            $table->timestamp('paid_at')->nullable();
            $table->json('metadata')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('donations');
    }
};
