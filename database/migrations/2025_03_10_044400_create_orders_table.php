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
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
            $table->string('first_name')->nullable();
            $table->string('last_name')->nullable();
            $table->string('companyName')->nullable();
            $table->string('country')->nullable();
            $table->string('houseNo')->nullable();
            $table->string('address')->nullable();
            $table->string('city')->nullable();
            $table->integer('postcode')->nullable();
            $table->string('phone')->nullable();
            $table->string('email')->nullable();
            $table->tinyInteger('subscribe')->default('0');
            $table->longText('orderNotes')->nullable();
            $table->longText('productVariants');
            $table->integer('quantity')->default('0');
            $table->decimal('price')->default('0.00');
            $table->string('discountCode')->nullable();
            $table->tinyInteger('tc')->default('0');
            $table->timestamp('date')->nullable();
            $table->timestamp('deliveryDate')->nullable();
            $table->enum('status', [
                'ORDER RECEIVED',
                'PROCESSING',
                'SHIPPED',
                'IN TRANSIT',
                'OUT FOR DELIVERY',
                'DELIVERED',
                'UNDELIVERED',
                'DELAYED',
                'RETURN INITIATED',
                'ON HOLD',
                'MISROUTED',
                'DAMAGED',
                'LOST',
                'CANCELLED ORDER'
            ])->default('ORDER RECEIVED');
            $table->enum('paymentStatus', [
                'PENDING',
                'PROCESSING',
                'COMPLETED',
                'FAILED',
                'CANCELLED',
                'REFUNDED',
                'CHARGEBACK',
                'EXPIRED',
                'ON HOLD'
            ])->default('PENDING');
            $table->string('payment_id')->nullable();
            $table->timestamps();
            $table->softDeletes();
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
