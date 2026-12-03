<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tbl_skill', function (Blueprint $table): void {
            $table->id();
            $table->string('nomor', 10)->default('01');
            $table->string('kategori', 50);
            $table->string('judul', 100);
            $table->text('detail');
            $table->unsignedTinyInteger('level')->default(80);
            $table->integer('urutan')->default(1);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tbl_skill');
    }
};
