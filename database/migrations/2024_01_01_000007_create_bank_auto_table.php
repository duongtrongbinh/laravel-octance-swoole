<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('bank_auto', function (Blueprint $table) {
            $table->id();
            $table->string('tid')->nullable();
            $table->text('description')->nullable();
            $table->decimal('amount', 15, 2)->default(0);
            $table->decimal('cusum_balance', 15, 2)->default(0);
            $table->timestamp('time')->nullable();
            $table->string('bank_sub_acc_id', 64)->nullable();
            $table->string('username', 64)->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index(['tid', 'time']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bank_auto');
    }
};
