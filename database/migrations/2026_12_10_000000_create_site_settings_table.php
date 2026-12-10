<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Tabel baru khusus pengaturan situs (WhatsApp & media sosial).
     * Tidak menyentuh tabel lama: packages, portfolios, schedules, reviews, inquiries.
     */
    public function up(): void
    {
        Schema::create('site_settings', function (Blueprint $table) {
            $table->id();
            $table->string('whatsapp_number', 30)->nullable()
                ->comment('Nomor WA sesuai input admin, contoh: 0812-3456-7890 / +62 812 3456 7890');
            $table->string('whatsapp_button_text', 60)->default('Konsultasi via WhatsApp');
            $table->text('whatsapp_default_message')->nullable();
            $table->string('instagram_url')->nullable();
            $table->boolean('is_whatsapp_active')->default(true);
            $table->timestamps();
        });

        // Satu baris default agar SiteSetting::first() langsung tersedia.
        // Nomor WA sengaja dikosongkan: tombol WA baru tampil setelah admin mengisinya di /admin.
        DB::table('site_settings')->insert([
            'whatsapp_number'          => null,
            'whatsapp_button_text'     => 'Konsultasi via WhatsApp',
            'whatsapp_default_message' => 'Halo Bacirita Wedding, saya ingin konsultasi mengenai rencana pernikahan saya.',
            'instagram_url'            => null,
            'is_whatsapp_active'       => true,
            'created_at'               => now(),
            'updated_at'               => now(),
        ]);
    }

    public function down(): void
    {
        Schema::dropIfExists('site_settings');
    }
};
