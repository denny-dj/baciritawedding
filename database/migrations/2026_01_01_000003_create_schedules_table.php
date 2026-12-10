<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('schedules', function (Blueprint $table) {
            $table->id();
            $table->date('event_date')->unique();
            $table->string('status', 20)->default('available'); // available|limited|booked
            $table->text('internal_note')->nullable();          // RAHASIA: nama klien/venue, tidak tampil di publik
            $table->boolean('is_published')->default(true);
            $table->timestamps();

            $table->index(['is_published', 'event_date']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('schedules');
    }
};
