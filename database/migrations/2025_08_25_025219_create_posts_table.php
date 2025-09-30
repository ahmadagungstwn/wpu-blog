<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('posts', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('slug')->unique();
            // relasi ke tabel categories cara 1
            $table->foreignId('category_id')->constrained()->cascadeOnDelete();
            // relasi ke tabel users cara 2
            $table
                ->foreignId('author_id')
                ->constrained(table: 'users', indexName: 'posts_author_id')
                ->cascadeOnDelete();
            // relasi ke tabel users cara 3
            // $table->unsignedBigInteger('author_id'); // relasi ke tabel users dengan foreign key nama author_id
            // $table->foreign('author_id')->references('id')->on('users')->onDelete('cascade');

            $table->text('body');
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('posts');
    }
};
