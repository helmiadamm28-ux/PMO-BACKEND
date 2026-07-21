<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('books', function (Blueprint $table) {
            $table->id();
            $table->string('title');           
            $table->string('author');          
            $table->string('publisher');       
            $table->year('year_published');    
            $table->string('isbn')->unique();  
            
            $table->foreignId('category_id')->constrained('categories')->onDelete('cascade');
            
            $table->foreignId('bookshelf_id')->constrained('bookshelves')->onDelete('cascade');
            
            $table->integer('stock');          
            $table->string('cover_image')->nullable(); 
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('books');
    }
};