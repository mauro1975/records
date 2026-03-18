<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('performance_logs')) {
            return;
        }
        Schema::create('performance_logs', function (Blueprint $table) {
            $table->id();
            $table->string('session_token', 64)->index();
            $table->string('url', 500);
            $table->integer('load_time_ms')->nullable();
            $table->integer('ttfb_ms')->nullable();
            $table->integer('dom_interactive_ms')->nullable();
            $table->text('js_error')->nullable();
            $table->timestamp('created_at')->useCurrent();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('performance_logs');
    }
};
