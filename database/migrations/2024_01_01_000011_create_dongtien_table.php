<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('dongtien', function (Blueprint $table) {
            $table->id();
            $table->decimal('sotientruoc', 15, 2)->nullable();
            $table->decimal('sotienthaydoi', 15, 2)->nullable();
            $table->decimal('sotiensau', 15, 2)->nullable();
            $table->timestamp('thoigian')->nullable();
            $table->text('noidung')->nullable();
            $table->string('username')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index(['username', 'thoigian']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('dongtien');
    }
};
