<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('referrals', function (Blueprint $table) {
            $table->id();
            $table->foreignId('referrer_id')->constrained('users');
            $table->foreignId('referred_user_id')->unique()->constrained('users');
            $table->string('status')->default('pending');
            $table->decimal('reward_amount', 18, 2)->default(5);
            $table->string('reward_currency', 3)->default('CAD');
            $table->foreignId('wallet_transaction_id')->nullable()->unique()->constrained('wallet_transactions');
            $table->foreignId('rewarded_by')->nullable()->constrained('users');
            $table->timestamp('rewarded_at')->nullable();
            $table->softDeletes();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('referrals');
    }
};
