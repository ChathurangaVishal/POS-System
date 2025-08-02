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
        Schema::create('barcodes', function (Blueprint $table) {
            $table->id('barcode_id')->nullable();
            $table->unsignedBigInteger('item_id')->nullable();
            $table->longText('price')->nullable();
            $table->longText('code')->nullable();
            $table->integer('description')->nullable();
            $table->timestamps();

            $table->foreign('item_id')->references('item_id')->on('items');

         });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        //
    }
};
