<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('time_subscriptions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('service_id')->constrained()->onDelete('cascade');
            $table->foreignId('payment_id')->constrained()->onDelete('cascade');
            $table->date('starts_at');
            $table->date('expires_at');
            $table->enum('status', ['active', 'expired'])->default('active');
            $table->timestamps();

            $table->index(['service_id', 'expires_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('time_subscriptions');
    }
};
