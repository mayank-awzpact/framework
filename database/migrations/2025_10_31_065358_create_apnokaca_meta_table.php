<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
   public function up()
{
    Schema::create('apnokaca_meta', function (Blueprint $table) {
        $table->id();
        $table->unsignedBigInteger('category_id')->nullable();
        $table->string('meta_title', 255);
        $table->string('meta_description', 500);
        $table->string('meta_tags', 255)->nullable();
        $table->boolean('is_deleted')->default(0);
        $table->timestamps();
        $table->foreign('category_id')->references('id')->on('apnokaca_categories')->onDelete('cascade');
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('apnokaca_meta');
    }
};
