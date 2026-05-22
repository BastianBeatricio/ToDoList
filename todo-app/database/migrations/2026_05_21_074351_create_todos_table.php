<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('todos', function (Blueprint $table) {
            $table->id();
            $table->string('task_name');
            $table->string('category')->default('academic');
            $table->boolean('is_completed')->default(false);
            $table->timestamps();
        });

        Schema::create('jam_minus', function (Blueprint $table) {
            $table->id();
            $table->string('keterangan');
            $table->integer('jumlah_jam');
            $table->timestamps();
        });

        Schema::create('jam_plus', function (Blueprint $table) {
            $table->id();
            $table->string('keterangan');
            $table->integer('jumlah_jam');
            $table->timestamps();
        });

        Schema::create('pesan_dosen', function (Blueprint $table) {
            $table->id();
            $table->string('tujuan');
            $table->text('pesan');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pesan_dosen');
        Schema::dropIfExists('jam_plus');
        Schema::dropIfExists('jam_minus');
        Schema::dropIfExists('todos');
    }
};