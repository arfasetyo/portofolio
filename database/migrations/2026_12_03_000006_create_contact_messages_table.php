<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tbl_kontak', function (Blueprint $table): void {
            $table->id();
            $table->string('nama', 150);
            $table->string('email', 150);
            $table->string('telepon', 50)->nullable();
            $table->string('kategori', 50)->default('diskusi');
            $table->string('layanan', 50)->default('web');
            $table->text('pesan');
            $table->boolean('is_read')->default(false);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tbl_kontak');
    }
};
