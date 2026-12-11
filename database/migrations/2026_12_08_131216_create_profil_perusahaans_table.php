<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('profil_perusahaans', function (Blueprint $table) {
            $table->id();$table->string('nama_perusahaan');
            $table->string('tagline')->nullable();$table->text('tentang');
            $table->text('visi')->nullable();$table->text('misi')->nullable();
            $table->string('alamat')->nullable();$table->string('email')->nullable();
            $table->string('telepon')->nullable();$table->string('logo')->nullable();
            $table->string('banner')->nullable();$table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('profil_perusahaans');
    }
};
