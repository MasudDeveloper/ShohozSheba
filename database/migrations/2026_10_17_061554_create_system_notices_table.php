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
        Schema::create('system_notices', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->text('message');
            $table->enum('type', ['info', 'warning', 'danger', 'marquee'])->default('info');
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('document_records', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->string('document_type'); // nid, smart_card, birth_v1, birth_v2, marksheet, tin, trade_dncc, etc.
            $table->string('identifier_no')->nullable();
            $table->string('person_name')->nullable();
            $table->json('data');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('document_records');
        Schema::dropIfExists('system_notices');
    }
};
