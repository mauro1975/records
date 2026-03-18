<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('events')) {
            return;
        }
        Schema::create('events', function (Blueprint $table) {
            $table->id();
            $table->string('session_token', 64)->index();
            $table->string('event_type', 50);
            $table->string('element', 500)->nullable();
            $table->string('url', 500);
            $table->json('meta')->nullable();
            $table->timestamp('created_at')->useCurrent();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('events');
    }
};
