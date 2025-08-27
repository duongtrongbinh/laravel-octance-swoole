<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('username')->unique();
            $table->string('password');
            $table->string('token')->nullable();
            $table->decimal('money', 15, 2)->default(0);
            $table->enum('level', ['admin', 'daily', 'member'])->default('member');
            $table->boolean('banned')->default(false);
            $table->timestamp('createdate')->nullable();
            $table->string('email')->unique()->nullable();
            $table->string('ref')->nullable();
            $table->decimal('ref_money', 15, 2)->default(0);
            $table->boolean('daily')->default(false);
            $table->string('otp')->nullable();
            $table->string('ip')->nullable();
            $table->string('user_agent')->nullable();
            $table->string('device')->nullable();
            $table->decimal('chietkhau', 5, 2)->default(0);
            $table->string('time')->nullable();
            $table->decimal('chitieu', 15, 2)->default(0);
            $table->decimal('total_money', 15, 2)->default(0);
            $table->string('phone')->nullable();
            $table->string('fullname')->nullable();
            $table->decimal('used_money', 15, 2)->default(0);
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('password_reset_tokens', function (Blueprint $table) {
            $table->string('email')->primary();
            $table->string('token');
            $table->timestamp('created_at')->nullable();
        });

        Schema::create('sessions', function (Blueprint $table) {
            $table->string('id')->primary();
            $table->foreignId('user_id')->nullable()->index();
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->longText('payload');
            $table->integer('last_activity')->index();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('users');
        Schema::dropIfExists('password_reset_tokens');
        Schema::dropIfExists('sessions');
    }
};
