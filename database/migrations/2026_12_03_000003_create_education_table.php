<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tbl_pendidikan', function (Blueprint $table): void {
            $table->id();
            $table->string('jurusan', 150);
            $table->string('instansi', 150);
            $table->string('periode', 50);
            $table->text('deskripsi')->nullable();
            $table->integer('urutan')->default(1);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tbl_pendidikan');
    }
};
