<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('apnokaca_posts', function (Blueprint $table) {
            // Change meta_keywords and meta_description from TEXT to STRING (VARCHAR 255)
            $table->string('meta_keywords', 255)->nullable()->change();
            $table->string('meta_description', 255)->nullable()->change();
            
            // Add new column meta_image
            $table->string('meta_image')->nullable()->after('meta_description');
        });
    }

    public function down(): void
    {
        Schema::table('apnokaca_posts', function (Blueprint $table) {
            $table->text('meta_keywords')->nullable()->change();
            $table->text('meta_description')->nullable()->change();
            $table->dropColumn('meta_image');
        });
    }
};
