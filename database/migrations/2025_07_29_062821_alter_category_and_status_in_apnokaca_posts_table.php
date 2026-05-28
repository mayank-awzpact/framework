<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {

        DB::statement('ALTER TABLE apnokaca_posts ALTER COLUMN category TYPE BIGINT USING category::bigint');
        DB::statement('ALTER TABLE apnokaca_posts ALTER COLUMN status TYPE INTEGER USING status::integer');
    }

    public function down(): void
    {
        DB::statement('ALTER TABLE apnokaca_posts ALTER COLUMN category TYPE VARCHAR USING category::varchar');
        DB::statement('ALTER TABLE apnokaca_posts ALTER COLUMN status TYPE VARCHAR USING status::varchar');
    }
};
