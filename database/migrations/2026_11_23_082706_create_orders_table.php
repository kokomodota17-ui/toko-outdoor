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
        $table->foreignId('user_id')->constrained()->onDelete('cascade'); // Akun Customer yang pesan
        $table->foreignId('product_id')->constrained()->onDelete('cascade');
        $table->string('invoice_number')->unique();
        $table->integer('qty');
        $table->integer('total_price');
        $table->enum('status', ['pending', 'selesai', 'batal'])->default('pending');
        $table->timestamps();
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
