<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
   public function up(): void
{
    Schema::create('foods', function (Blueprint $table) {
        $table->id();
        $table->string('name');        // Nama Makanan
        $table->text('description');   // Deskripsi
        $table->integer('price');      // Harga
        $table->timestamps();
    });
}
};
