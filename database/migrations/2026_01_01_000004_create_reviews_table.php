<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('reviews', function (Blueprint $table) {
            $table->id();
            $table->string('couple_name');
            $table->foreignId('package_id')->nullable()->constrained()->nullOnDelete();
            $table->string('platform', 30)->default('instagram_story'); // instagram_story|instagram_feed|bridestory|google
            $table->text('quote');
            $table->unsignedTinyInteger('rating')->nullable();   // 1–5, opsional (Bridestory/Google)
            $table->string('screenshot')->nullable();
            $table->string('source_url', 500)->nullable();       // link asli postingan/highlight
            $table->string('instagram_handle')->nullable();      // contoh: @nadia.rizky
            $table->date('posted_at')->nullable();
            $table->boolean('is_published')->default(true);
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reviews');
    }
};
