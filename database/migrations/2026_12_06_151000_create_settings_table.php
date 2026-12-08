<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('settings', function (Blueprint $table) {
            $table->id();
            $table->string('key')->unique();
            $table->text('value')->nullable();
            $table->timestamps();
        });

        $defaults = [
            ['key' => 'bkash_number', 'value' => '01351283384'],
            ['key' => 'nagad_number', 'value' => '01351283384'],
            ['key' => 'rocket_number', 'value' => '01351283384'],
            ['key' => 'support_whatsapp', 'value' => '01351283384'],
            ['key' => 'support_telegram', 'value' => 'ShohozShebaSupport'],
            ['key' => 'recharge_note', 'value' => 'বিকাশ/নগদ/রকেট পার্সোনাল নম্বরে Send Money করে TrxID সাবমিট করুন।'],
        ];

        foreach ($defaults as $row) {
            DB::table('settings')->insert([
                'key' => $row['key'],
                'value' => $row['value'],
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('settings');
    }
};
