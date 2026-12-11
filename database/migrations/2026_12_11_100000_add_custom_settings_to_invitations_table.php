<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Fitur 3 — Kustomisasi tampilan undangan per klien.
 * ADDITIVE: hanya menambah kolom JSON `custom_settings` (nullable). Data lama aman.
 * Isi: bg_color, accent_color, text_color, font_pair, show_gallery, show_gift, show_countdown, show_quote, show_rsvp.
 */
return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('invitations') && ! Schema::hasColumn('invitations', 'custom_settings')) {
            Schema::table('invitations', function (Blueprint $table) {
                $table->json('custom_settings')->nullable()->after('bank_accounts');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('invitations') && Schema::hasColumn('invitations', 'custom_settings')) {
            Schema::table('invitations', function (Blueprint $table) {
                $table->dropColumn('custom_settings');
            });
        }
    }
};
