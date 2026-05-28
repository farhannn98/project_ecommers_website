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
        Schema::table('portfolios', function (Blueprint $table) {
            // Menambahkan kolom detail sesuai dengan screenshot UI lu
            $table->text('description')->after('category')->nullable();
            $table->json('features')->after('description')->nullable(); // Menampung list fitur terpasang
            $table->json('tech_stack')->after('features')->nullable(); // Menampung list icon teknologi yang dipakai
            $table->bigInteger('total_investment')->after('tech_stack')->default(0); // Nilai proyek
            $table->string('timeline')->after('total_investment')->nullable(); // Misal: "7 Hari"
            $table->string('complexity')->after('timeline')->nullable(); // Misal: "Medium"
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('portfolios', function (Blueprint $table) {
            $table->dropColumn([
                'description', 
                'features', 
                'tech_stack', 
                'total_investment', 
                'timeline', 
                'complexity'
            ]);
        });
    }
};