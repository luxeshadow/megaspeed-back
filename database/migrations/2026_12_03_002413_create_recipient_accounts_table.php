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
        Schema::create('recipient_accounts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('recipient_id')->constrained('recipients');
            $table->foreignId('operator_id')->constrained('operators');
            $table->string('phone_number');
            $table->string('status')->default('active');
            $table->softDeletes();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('recipient_accounts');
    }
};
