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
        Schema::create('order_requests', function (Blueprint $table) {
            $table->id();
            $table->string('reference_code', 32)->unique();
            $table->string('customer_name', 120);
            $table->string('customer_email', 160);
            $table->string('customer_whatsapp', 40);
            $table->string('business_name', 140)->nullable();
            $table->json('items');
            $table->unsignedBigInteger('total_amount');
            $table->text('notes')->nullable();
            $table->string('status', 30)->default('simulated_pending');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('order_requests');
    }
};
