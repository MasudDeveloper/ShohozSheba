<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::table('services')
            ->whereIn('slug', ['tin_certificate', 'marksheet_maker', 'vaccine_card'])
            ->update([
                'is_active' => false,
                'updated_at' => now(),
            ]);
    }

    public function down(): void
    {
        DB::table('services')
            ->whereIn('slug', ['tin_certificate', 'marksheet_maker', 'vaccine_card'])
            ->update([
                'is_active' => true,
                'updated_at' => now(),
            ]);
    }
};
