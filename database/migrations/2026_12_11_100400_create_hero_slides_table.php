<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/** Fitur 7 — Hero dinamis (video / slideshow foto klien). Tabel baru. */
return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('hero_slides')) {
            return;
        }

        Schema::create('hero_slides', function (Blueprint $table) {
            $table->id();
            $table->string('media_type', 10)->default('image'); // image | video
            $table->string('image')->nullable();       // foto slide / poster video
            $table->string('video_file')->nullable();  // MP4/WebM upload
            $table->string('video_url')->nullable();   // atau URL MP4 eksternal
            $table->string('eyebrow', 120)->nullable();
            $table->string('title', 200)->nullable();
            $table->string('subtitle', 400)->nullable();
            $table->string('cta_label', 60)->nullable();
            $table->string('cta_action', 20)->default('konsultasi'); // konsultasi | booking | url
            $table->string('cta_url')->nullable();
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->index(['is_active', 'sort_order']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('hero_slides');
    }
};
