<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddStatusToBlogCommentApnoKaCaTable extends Migration
{
    public function up()
    {
        Schema::table('blog_comment_apno_ka_ca', function (Blueprint $table) {
            $table->tinyInteger('status')->default(1)->after('created_at'); 
        });
    }

    public function down()
    {
        Schema::table('blog_comment_apno_ka_ca', function (Blueprint $table) {
            $table->dropColumn('status');
        });
    }
}
