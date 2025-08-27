<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->string('code')->unique();
            $table->string('username');
            $table->string('seller');
            $table->binary('dichvu');
            $table->integer('soluong');
            $table->decimal('sotien', 15, 2);
            $table->timestamp('thoigian');
            $table->string('loai');
            $table->foreignId('id_dichvu')->nullable()->constrained('dichvu')->onDelete('set null');
            $table->string('time');
            $table->string('ip')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index(['code', 'username', 'thoigian']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
