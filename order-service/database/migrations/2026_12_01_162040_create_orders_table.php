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
        Schema::create('orders', function (Blueprint $table) {
    $table->id();
    $table->unsignedBigInteger('user_id');
    $table->string('customer_name');
    $table->string('customer_email');
    $table->unsignedBigInteger('service_id');
    $table->string('service_name');
    $table->decimal('unit_price', 8, 2);
    $table->integer('item_count');
    $table->decimal('total_price', 8, 2);
    $table->string('status')->default('Pending');
    $table->timestamps();

    $table->foreign('service_id')->references('id')->on('services');
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
