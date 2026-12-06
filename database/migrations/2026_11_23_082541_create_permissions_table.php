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
    Schema::create('permissions', function (Blueprint $table) {
        $table->id();
        $table->string('name')->unique(); // Contoh: manage_categories, manage_products, manage_users, manage_orders, create_order
        $table->string('label');          // Nama deskriptif untuk tampilan centang RBAC
        $table->timestamps();
    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('permissions');
    }
};
