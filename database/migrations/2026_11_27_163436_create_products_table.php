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
        Schema::create('products', function (Blueprint $table) {
           $table->id();

           $table->foreignId('category_id')
                 ->constrained('categories')
                 ->restrictOnDelete();

           $table->string('name_ar');
           $table->string('name_en');
           $table->string('name_jp')->nullable();

           $table->text('description')->nullable();
           $table->decimal('price', 8, 2);

           $table->text('ingredients_ar')->nullable();
           $table->text('ingredients_en')->nullable();

           $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
