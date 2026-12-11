<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/** Fitur 6 — Galeri Bacirita Wedding (Behind The Scenes): foto & video. Tabel baru. */
return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('bts_galleries')) {
            return;
        }

        Schema::create('bts_galleries', function (Blueprint $table) {
            $table->id();
            $table->string('title', 150)->nullable();
            $table->string('caption', 500)->nullable();
            $table->string('media_type', 10)->default('photo'); // photo | video
            $table->string('photo')->nullable();     // foto (upload)
            $table->string('video_file')->nullable(); // video MP4/WebM (upload)
            $table->string('video_url')->nullable();  // atau link YouTube / MP4 eksternal
            $table->string('thumbnail')->nullable();  // poster video (opsional)
            $table->date('taken_at')->nullable();
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->index(['is_active', 'media_type', 'sort_order']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bts_galleries');
    }
};
