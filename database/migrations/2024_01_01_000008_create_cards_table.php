<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('cards', function (Blueprint $table) {
            $table->id();
            $table->string('code', 32)->nullable();
            $table->string('username', 32);
            $table->string('loaithe', 32);
            $table->decimal('menhgia', 15, 2);
            $table->decimal('thucnhan', 15, 2)->default(0);
            $table->text('seri');
            $table->text('pin');
            $table->timestamp('createdate');
            $table->string('status', 32);
            $table->text('note');
            $table->timestamps();
            $table->softDeletes();

            $table->index(['code', 'status', 'createdate']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('cards');
    }
};
