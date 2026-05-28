<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('myitr_news', function (Blueprint $table) {
            $table->string('intro_image')->nullable()->after('published_at');
        });
    }

    public function down()
    {
        Schema::table('myitr_news', function (Blueprint $table) {
            $table->dropColumn('intro_image');
        });
    }
};
