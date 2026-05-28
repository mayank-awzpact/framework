<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('myitr_news', function (Blueprint $table) {
            $table->id();
            $table->string('news_title');
            $table->string('slug')->nullable();
            $table->string('news_heading');
            $table->string('created_by_alias');
            $table->text('synopsis');
            $table->longText('content');
            $table->unsignedBigInteger('category');
            $table->string('tags')->nullable();
            $table->integer('status')->default(1);
            $table->timestamp('published_at')->nullable();
           $table->string('meta_title')->nullable();
            $table->string('meta_keywords')->nullable();
            $table->string('meta_description')->nullable();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('myitr_news');
    }
};
