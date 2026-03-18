<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('page_views')) {
            return;
        }
        Schema::create('page_views', function (Blueprint $table) {
            $table->id();
            $table->string('session_token', 64)->index();
            $table->string('url', 500);
            $table->string('title', 300)->nullable();
            $table->string('referrer', 500)->nullable();
            $table->smallInteger('time_on_page_seconds')->default(0);
            $table->tinyInteger('scroll_depth_pct')->default(0);
            $table->timestamp('created_at')->useCurrent();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('page_views');
    }
};
