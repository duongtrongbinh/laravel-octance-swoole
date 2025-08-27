<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('reports', function (Blueprint $table) {
            $table->id();
            $table->string('username')->nullable();
            $table->string('dichvu')->nullable();
            $table->string('taikhoan')->nullable();
            $table->text('lydo')->nullable();
            $table->string('thoigian')->nullable();
            $table->string('trangthai')->nullable();
            $table->text('ghichu')->nullable();
            $table->string('code')->nullable();
            $table->string('shop')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index(['username', 'trangthai']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reports');
    }
};
