<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('services', function (Blueprint $table) {
            $table->unsignedInteger('estimated_minutes')->default(20)->after('delivery_time');
        });

        Schema::table('orders', function (Blueprint $table) {
            $table->unsignedInteger('estimated_minutes')->default(20)->after('price');
            $table->timestamp('expected_delivery_at')->nullable()->after('estimated_minutes');
        });

        Schema::create('order_messages', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained('orders')->onDelete('cascade');
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->enum('sender_role', ['shopkeeper', 'admin'])->default('shopkeeper');
            $table->text('message');
            $table->boolean('is_read')->default(false);
            $table->timestamps();
        });

        // Backfill existing orders so countdown works immediately on existing rows
        $orders = DB::table('orders')->whereNull('expected_delivery_at')->get();
        foreach ($orders as $order) {
            $createdAt = $order->created_at ? \Carbon\Carbon::parse($order->created_at) : now();
            DB::table('orders')->where('id', $order->id)->update([
                'estimated_minutes' => 20,
                'expected_delivery_at' => $createdAt->copy()->addMinutes(20),
            ]);
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('order_messages');

        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn(['estimated_minutes', 'expected_delivery_at']);
        });

        Schema::table('services', function (Blueprint $table) {
            $table->dropColumn('estimated_minutes');
        });
    }
};
