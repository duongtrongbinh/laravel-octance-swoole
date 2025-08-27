<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('momo', function (Blueprint $table) {
            $table->id();
            $table->string('request_id', 64)->nullable();
            $table->text('tranId')->nullable();
            $table->text('partnerId')->nullable();
            $table->text('partnerName')->nullable();
            $table->text('amount')->nullable();
            $table->text('comment')->nullable();
            $table->timestamp('time')->nullable();
            $table->string('username', 32)->nullable();
            $table->string('status', 32)->default('xuly');
            $table->timestamps();
            $table->softDeletes();

            $table->unique('request_id');
            $table->index(['status', 'time']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('momo');
    }
};
