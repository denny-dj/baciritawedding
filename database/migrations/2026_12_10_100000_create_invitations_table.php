<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Modul Undangan Digital Bacirita Wedding.
 * Hanya MEMBUAT tabel baru (invitations & invitation_rsvps),
 * tidak menyentuh tabel lama (packages, portfolios, schedules, reviews, inquiries, site_settings).
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('invitations', function (Blueprint $table) {
            $table->id();

            // 1. Pengaturan & Tema
            $table->string('slug', 100)->unique();
            $table->string('theme', 40)->default('classic-islamic'); // monochrome-editorial | classic-islamic | pure-ivory
            $table->string('timezone', 40)->default('Asia/Makassar'); // WIB / WITA / WIT, untuk countdown & kalender
            $table->boolean('is_active')->default(true);

            // 2. Data Mempelai
            $table->string('groom_name', 80);
            $table->string('groom_full_name', 150)->nullable();
            $table->text('groom_parents')->nullable();
            $table->string('groom_photo')->nullable();

            $table->string('bride_name', 80);
            $table->string('bride_full_name', 150)->nullable();
            $table->text('bride_parents')->nullable();
            $table->string('bride_photo')->nullable();

            $table->string('quote_title')->nullable()->default('QS. Ar-Rum: 21');
            $table->text('quote_text')->nullable(); // default teks diisi dari Model (kolom TEXT tidak bisa default di semua versi MySQL)

            // 3. Waktu & Lokasi Acara
            $table->date('akad_date');
            $table->time('akad_time')->nullable();
            $table->string('akad_venue')->nullable();
            $table->text('akad_address')->nullable();
            $table->text('akad_maps_url')->nullable();

            $table->date('resepsi_date')->nullable();
            $table->time('resepsi_time')->nullable();
            $table->string('resepsi_venue')->nullable();
            $table->text('resepsi_address')->nullable();
            $table->text('resepsi_maps_url')->nullable();

            // 4. Galeri, Musik & Amplop Digital
            $table->string('cover_image')->nullable();
            $table->json('gallery_images')->nullable();
            $table->string('audio_file')->nullable();
            $table->json('bank_accounts')->nullable(); // [{bank_name, account_number, account_holder}]

            $table->timestamps();

            $table->index(['is_active', 'akad_date']);
        });

        Schema::create('invitation_rsvps', function (Blueprint $table) {
            $table->id();
            $table->foreignId('invitation_id')->constrained('invitations')->cascadeOnDelete();
            $table->string('guest_name', 100);
            $table->string('attendance', 20)->default('hadir'); // hadir | tidak_hadir | ragu
            $table->unsignedSmallInteger('guest_count')->default(1);
            $table->text('message')->nullable();
            $table->boolean('is_approved')->default(true);
            $table->timestamps();

            $table->index(['invitation_id', 'is_approved', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('invitation_rsvps');
        Schema::dropIfExists('invitations');
    }
};
