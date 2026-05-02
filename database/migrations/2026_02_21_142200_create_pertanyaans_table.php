<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pertanyaans', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('id_masyarakat');
            $table->foreign('id_masyarakat')
                  ->references('id')
                  ->on('masyarakats') 
                  ->onDelete('cascade');
            $table->unsignedBigInteger('id_admin')->nullable();
            $table->foreign('id_admin')
                  ->references('id')
                  ->on('admins')
                  ->onDelete('set null');
            $table->date('tgl');
            $table->text('isi_pertanyaan');
            $table->text('jawaban')->nullable();
            $table->enum('status', ['menunggu', 'sudah'])->default('menunggu');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pertanyaans');
    }
};