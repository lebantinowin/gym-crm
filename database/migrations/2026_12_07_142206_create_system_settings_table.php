<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('system_settings', function (Blueprint $table) {
            $table->id();
            $table->string('key')->unique();
            $table->text('value')->nullable();
            $table->timestamps();
        });

        DB::table('system_settings')->insert([
            ['key' => 'system_name', 'value' => 'Warzone Gym', 'created_at' => now(), 'updated_at' => now()],
            ['key' => 'system_logo', 'value' => '', 'created_at' => now(), 'updated_at' => now()],
            ['key' => 'system_color', 'value' => '#1d4ed8', 'created_at' => now(), 'updated_at' => now()],
            ['key' => 'currency', 'value' => 'PHP', 'created_at' => now(), 'updated_at' => now()],
            ['key' => 'timezone', 'value' => 'Asia/Manila', 'created_at' => now(), 'updated_at' => now()],
            ['key' => 'address', 'value' => '', 'created_at' => now(), 'updated_at' => now()],
            ['key' => 'phone', 'value' => '', 'created_at' => now(), 'updated_at' => now()],
            ['key' => 'email', 'value' => '', 'created_at' => now(), 'updated_at' => now()],
            ['key' => 'receipt_footer', 'value' => 'Thank you for training with us.', 'created_at' => now(), 'updated_at' => now()],
        ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('system_settings');
    }
};
