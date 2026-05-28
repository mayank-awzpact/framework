<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('posts', function (Blueprint $table) {
            $table->id(); 
            $table->string('blog_title');
            $table->string('blog_heading');
            $table->string('slug')->nullable();
            $table->string('created_by_alias')->nullable();
            $table->text('synopsis');
            $table->string('intro_image');
            $table->longText('content');
            $table->string('image');
            $table->string('category');
            $table->string('type');
            $table->integer('is_deleted')->default(0)->after('status');
            $table->string('status');
            $table->timestamp('published_at')->nullable();
            $table->string('meta_title')->nullable();
            $table->text('meta_keywords')->nullable();
            $table->text('meta_description')->nullable();
            $table->string('meta_og_image')->nullable();
            $table->timestamps(); 
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('posts');
    }
};
