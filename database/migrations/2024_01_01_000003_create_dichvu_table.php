<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('dichvu', function (Blueprint $table) {
            $table->id();
            $table->string('username')->nullable();
            $table->binary('dichvu')->nullable();
            $table->decimal('gia', 15, 2)->nullable();
            $table->string('loai')->nullable();
            $table->timestamp('thoigian')->nullable();
            $table->longText('mota')->nullable();
            $table->string('display')->nullable();
            $table->timestamp('capnhat')->nullable();
            $table->integer('mua_toi_da')->nullable();
            $table->string('quocgia')->nullable();
            $table->integer('mua_toi_thieu')->default(1);
            $table->longText('luuy')->nullable();
            $table->integer('stt')->default(0);
            $table->string('check_live')->default('OFF');
            $table->timestamps();
            $table->softDeletes();
            
            $table->index(['display', 'loai']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('dichvu');
    }
};
