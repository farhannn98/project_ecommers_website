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
        $table->string('client_name');
        $table->string('whatsapp_number');
        $table->string('package_foundation'); // Contoh: "Landing Page"
        $table->string('package_infrastructure'); // Contoh: "Standard Cloud"
        $table->text('additional_features')->nullable(); // Menampung fitur tambahan yang dipilih
        $table->integer('total_price'); // Total harga setelah kalkulasi
        $table->enum('status', ['Pending', 'In Progress', 'Completed'])->default('Pending');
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
