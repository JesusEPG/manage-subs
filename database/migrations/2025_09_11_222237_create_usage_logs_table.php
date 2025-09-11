<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('usage_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('credit_subscription_id')->constrained()->onDelete('cascade');
            $table->integer('credits_used')->default(1);
            $table->date('used_at');
            $table->timestamps();

            $table->index(['credit_subscription_id', 'used_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('usage_logs');
    }
};
