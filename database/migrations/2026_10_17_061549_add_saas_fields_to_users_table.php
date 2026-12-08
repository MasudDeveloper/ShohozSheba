<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('shop_name')->nullable()->after('name');
            $table->string('phone')->nullable()->unique()->after('email');
            $table->enum('role', ['superadmin', 'shopkeeper'])->default('shopkeeper')->after('phone');
            $table->enum('tier', ['regular', 'vip'])->default('regular')->after('role');
            $table->decimal('balance', 10, 2)->default(0.00)->after('tier');
            $table->enum('status', ['active', 'suspended'])->default('active')->after('balance');
            $table->string('avatar')->nullable()->after('status');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['shop_name', 'phone', 'role', 'tier', 'balance', 'status', 'avatar']);
        });
    }
};
