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
    Schema::table('budget_2026', function (Blueprint $table) {
        $table->tinyInteger('status')->default(1)->after('pdf');
    });
}

public function down()
{
    Schema::table('budget_2026', function (Blueprint $table) {
        $table->dropColumn('status');
    });
}

};
