<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('giftcode', function (Blueprint $table) {
            $table->id();
            $table->string('username')->nullable();
            $table->string('code')->nullable();
            $table->timestamp('thoigian')->nullable();
            $table->decimal('sotien', 15, 2)->default(0);
            $table->text('ghichu')->nullable();
            $table->timestamp('capnhat')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->unique('code');
            $table->index(['code', 'thoigian']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('giftcode');
    }
};
