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
        Schema::create('converted_documents', function (Blueprint $table) {
            $table->id();
            $table->string('original_name');   // original file name
            $table->string('original_path');   // path where uploaded file is stored
            $table->string('converted_name');  // new converted file name
            $table->string('converted_path');  // path to converted file
            $table->string('format');          // pdf / docx
            $table->integer('size')->nullable(); // converted file size in KB
            $table->timestamps();              // created_at & updated_at
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('converted_documents');
    }
};
