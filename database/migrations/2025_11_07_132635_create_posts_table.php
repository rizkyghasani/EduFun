<?php

// database/migrations/*_create_posts_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('posts', function (Blueprint $table) {
            $table->id();
            $table->string('title')->unique();       // Judul postingan
            $table->string('slug')->unique();        // URL slug
            $table->string('category');              // Kategori (Data Science / Network Security)
            $table->string('writer');                // Penulis
            $table->text('excerpt');                 // Informasi singkat/Ringkasan
            $table->text('body');                    // Materi lengkap
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('posts');
    }
};