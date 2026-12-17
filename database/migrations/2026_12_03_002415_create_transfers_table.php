<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('transfers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('sender_id')->constrained('users');
            $table->foreignId('recipient_account_id')->constrained('recipient_accounts');
            $table->foreignId('deposit_id')->nullable()->unique()->constrained('deposits');
            $table->string('transfer_reference')->unique();
            $table->string('funding_method');
            $table->decimal('send_amount', 18, 2);
            $table->string('source_currency', 3);
            $table->string('execution_method')->nullable();
            $table->string('execution_method_reference')->nullable();
            $table->decimal('receive_amount', 18, 2);
            $table->decimal('transfer_rate', 18, 6);
            $table->string('destination_currency', 3);
            $table->string('status')->default('pending');
            $table->timestamp('status_updated_at')->nullable();
            $table->softDeletes();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transfers');
    }
};
