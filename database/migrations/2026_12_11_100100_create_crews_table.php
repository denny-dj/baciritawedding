<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/** Fitur 4 — Crew Bacirita Wedding (10 anggota di modal #tentang). Tabel baru. */
return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('crews')) {
            return;
        }

        Schema::create('crews', function (Blueprint $table) {
            $table->id();
            $table->string('name', 100);
            $table->string('position', 100)->nullable();
            $table->string('photo')->nullable();
            $table->string('instagram_url')->nullable();
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->index(['is_active', 'sort_order']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('crews');
    }
};
