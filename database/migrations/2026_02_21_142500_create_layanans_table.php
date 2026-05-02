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
        Schema::create('layanans', function (Blueprint $table) {
            $table->id();   
            $table->date('tgl');   
            $table->unsignedBigInteger('id_admin')->nullable();
            $table->foreign('id_admin')
                  ->references('id')
                  ->on('admins')
                  ->onDelete('set null');
            $table->string('nama_layanan');
            $table->text('deskripsi');
            $table->text('syarat');
            $table->text('alur');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('layanans');
    }
};
