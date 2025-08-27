<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('thesieure', function (Blueprint $table) {
            $table->id();
            $table->string('username')->nullable();
            $table->string('magiaodich')->nullable();
            $table->decimal('sotien', 15, 2)->nullable();
            $table->string('noidung')->nullable();
            $table->timestamp('time')->nullable();
            $table->string('status')->nullable();
            $table->string('message')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->unique('magiaodich');
            $table->index(['username', 'status', 'time']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('thesieure');
    }
};
