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
        Schema::create('service_packages', function (Blueprint $table) {
        $table->id();
        $table->enum('type', ['foundation', 'infrastructure', 'addon']); // Membedakan jenis pilihan
        $table->string('name'); // Contoh: "Landing Page", "Premium VPS"
        $table->integer('price'); // Disimpan dalam angka bersih (Contoh: 2500000)
        $table->boolean('is_active')->default(true); 
        $table->timestamps();
    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('service_packages');
    }
};
