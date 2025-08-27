<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('category', function (Blueprint $table) {
            $table->id();
            $table->integer('stt')->default(0);
            $table->string('title')->nullable();
            $table->string('display')->nullable();
            $table->string('img')->nullable();
            $table->timestamps();
            $table->softDeletes();
            
            $table->index('display');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('category');
    }
};
