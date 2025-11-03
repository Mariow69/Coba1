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
        Schema::create('recipes', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->text('description');
            $table->text('ingredients'); // Menyimpan bahan-bahan, bisa dipisahkan dengan baris baru
            $table->text('instructions'); // Menyimpan langkah-langkah
            $table->string('image')->nullable(); // URL gambar, boleh kosong
            $table->boolean('is_favorite')->default(false); // Untuk fitur favorit
            $table->timestamps(); // Membuat kolom created_at dan updated_at
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('recipes');
    }
};
