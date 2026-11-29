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
    Schema::create('payment_settings', function (Blueprint $table) {
        $table->id();
        $table->string('bank_name')->default('BCA');
        $table->string('account_number')->default('1234 5678 9012');
        $table->string('account_holder')->default('Isaac Abdika');
        $table->string('va_number')->default('1234 5678 9012');
        $table->boolean('qris_active')->default(false);
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('payment_settings');
    }
};
