<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/** Fitur 5 & 12 — Vendor rekanan + galeri foto hasil kerja sama. Tabel baru. */
return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('vendors')) {
            return;
        }

        Schema::create('vendors', function (Blueprint $table) {
            $table->id();
            $table->string('name', 150);
            $table->string('category', 40); // lihat App\Models\Vendor::CATEGORIES
            $table->text('description')->nullable();
            $table->string('instagram_url')->nullable();
            $table->string('logo')->nullable();
            $table->json('portfolio_photos')->nullable();
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->index(['is_active', 'category', 'sort_order']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('vendors');
    }
};
