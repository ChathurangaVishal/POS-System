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
    {   #t06 - This is Supplier Table
         Schema::create('suppliers', function (Blueprint $table) {
            $table->id('supplier_id');
            $table->string('name')->nullable();
            $table->string('image')->nullable();
            $table->string('gender')->nullable();
            $table->string('mobile_number')->unique();
            $table->string('email')->unique();
            $table->timestamp('email_verified_at')->nullable();
            $table->string('password')->nullable();
            $table->string('company')->nullable();
            $table->string('address_line_1')->nullable();
            $table->string('address_line_2')->nullable();
            $table->string('address_line_3')->nullable();
            $table->string('postal_code')->nullable();
            $table->string('city')->nullable();
            $table->integer('created_by');
            $table->integer('update_by')->nullable();
            $table->rememberToken();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('suppliers');
    }
};
