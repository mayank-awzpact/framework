<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('apnokaca_posts', function (Blueprint $table) {
            $table->string('type')->nullable()->change(); // ✅ make column nullable
        });
    }

    public function down(): void
    {
        Schema::table('apnokaca_posts', function (Blueprint $table) {
            $table->string('type')->nullable(false)->change(); // rollback (not nullable)
        });
    }
};
