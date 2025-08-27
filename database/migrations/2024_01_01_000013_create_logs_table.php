<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('logs', function (Blueprint $table) {
            $table->id();
            $table->string('username')->nullable();
            $table->text('content')->nullable();
            $table->timestamp('createdate')->nullable();
            $table->string('time')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index(['username', 'createdate']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('logs');
    }
};
