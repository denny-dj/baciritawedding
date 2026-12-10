<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('portfolios', function (Blueprint $table) {
            $table->id();
            $table->string('couple_name');                      // contoh: "Nadia & Rizky"
            $table->date('event_date')->nullable();
            $table->string('venue')->nullable();
            $table->string('category', 30)->default('intimate'); // intimate|outdoor|ballroom|traditional
            $table->text('concept')->nullable();
            $table->string('cover_image')->nullable();
            $table->json('gallery_images')->nullable();         // array path, urutan = urutan tampil
            $table->boolean('is_featured')->default(false);     // dipakai sebagai background Hero
            $table->boolean('is_published')->default(true);
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();

            $table->index(['is_published', 'category']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('portfolios');
    }
};
