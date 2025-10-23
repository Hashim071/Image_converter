<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('converted_images', function (Blueprint $table) {
            $table->id();
            $table->string('original_name');   // original uploaded file ka naam
            $table->string('original_path')->nullable();   // original image ka path
            $table->string('converted_name');  // converted file ka naam
            $table->string('converted_path');  // converted image ka path
            $table->string('format');          // target format (jpeg, png, webp...)
            $table->integer('size')->nullable(); // converted file size in KB
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('converted_images');
    }
};
