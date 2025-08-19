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
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->string('productName');
            $table->string('pageTitle');
            $table->decimal('oldPrice', 8, 2);
            $table->decimal('newPrice', 8, 2);
            $table->string('whatsappNumber');
            $table->string('videoUrl');
            $table->string('image1');
            $table->string('image2');
            $table->string('image3');
            $table->string('offer1Text');
            $table->decimal('offer1Value', 8, 2);
            $table->string('offer2Text');
            $table->decimal('offer2Value', 8, 2);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
