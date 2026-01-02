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
        Schema::create('product_variants', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('product_id');
            $table->foreign('product_id')->references('id')->on('products')->onDelete('cascade');
            $table->string('color');
            $table->enum('is_tassels', ['tassels','notassels'])->default('tassels');
            $table->enum('is_pile', ['standard','low','flatweave'])->default('standard');
            $table->text('weave')->nullable();
            $table->string('weight')->nullable();
            $table->string('material')->nullable();
            $table->longText('lead_time')->nullable();
            $table->decimal('price')->default('0.00');
            $table->enum('is_stock', ['In stock','Out stock'])->default('In stock');
            $table->integer('stock')->default('0');
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('product_variants');
    }
};
