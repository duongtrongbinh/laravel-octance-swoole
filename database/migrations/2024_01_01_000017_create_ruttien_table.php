<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ruttien', function (Blueprint $table) {
            $table->id();
            $table->string('username')->nullable();
            $table->string('ngan_hang')->nullable();
            $table->string('stk')->nullable();
            $table->text('chu_tai_khoan')->nullable();
            $table->decimal('sotien', 15, 2)->nullable();
            $table->timestamp('thoigian')->nullable();
            $table->string('trangthai')->nullable();
            $table->text('ghichu')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index(['username', 'trangthai', 'thoigian']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ruttien');
    }
};
