<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('circulars', function (Blueprint $table) {
            $table->id();
            $table->string('category');
            $table->string('circular_title');
            $table->date('circular_date');
            $table->string('circular_heading')->nullable();
            $table->text('description');
            $table->string('tags')->nullable();
            $table->string('pdf_file');
            $table->boolean('status')->default(1);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('circulars');
    }
};
