<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('sessions_analytics', function (Blueprint $table) {
            $table->id();
            $table->string('session_token', 64)->unique();
            $table->string('ip_hash', 64);
            $table->string('country', 64)->nullable();
            $table->string('region', 64)->nullable();
            $table->enum('device_type', ['desktop', 'tablet', 'mobile'])->default('desktop');
            $table->string('os', 100)->nullable();
            $table->string('browser', 100)->nullable();
            $table->smallInteger('screen_width')->nullable();
            $table->smallInteger('screen_height')->nullable();
            $table->string('language', 20)->nullable();
            $table->timestamp('created_at')->useCurrent();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sessions_analytics');
    }
};
