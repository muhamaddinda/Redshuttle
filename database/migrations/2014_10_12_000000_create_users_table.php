<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->enum('status',['aktif','nonaktif'])->default('aktif');
            $table->enum('role',['admin','kasir','owner'])->default('admin');
            $table->string('email')->unique();
            $table->timestamp('email_verified_at')->nullable();
            $table->string('password');
            $table->rememberToken();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        // Matikan foreign key sementara
        Schema::disableForeignKeyConstraints();

        Schema::dropIfExists('users');

        // Aktifkan lagi
        Schema::enableForeignKeyConstraints();
    }
};