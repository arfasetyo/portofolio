<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tbl_data_pribadi', function (Blueprint $table): void {
            $table->id();
            $table->string('nim', 30)->default('125103XXX');
            $table->string('nama', 150);
            $table->string('tagline', 200);
            $table->text('bio_ringkas')->nullable();
            $table->json('bio_lengkap')->nullable();
            $table->string('fokus_utama', 150)->default('Belajar Web Development & Laravel');
            $table->string('pendekatan', 150)->default('Belajar sedikit demi sedikit secara konsisten');
            $table->string('status_kerja', 200)->nullable();
            $table->string('domisili', 100)->default('Jakarta, Indonesia');
            $table->string('email', 100)->default('arfabimo31@gmail.com');
            $table->text('github_url')->nullable();
            $table->text('instagram_url')->nullable();
            $table->text('linkedin_url')->nullable();
            $table->text('website_url')->nullable();
            $table->string('footer_text', 150)->default('bimo. — personal portfolio');
            $table->string('copyright_text', 150)->default('© 2026 Bimo. Made while learning.');
            $table->json('badges')->nullable();
            $table->string('avatar', 255)->default('img/bimo.jpeg');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tbl_data_pribadi');
    }
};
