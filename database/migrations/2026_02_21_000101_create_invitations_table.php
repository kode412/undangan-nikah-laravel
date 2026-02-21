<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('invitations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('template_id')->nullable()->constrained('templates')->nullOnDelete();
            $table->string('slug')->unique();
            $table->string('title');
            $table->dateTime('event_date')->nullable();
            $table->string('timezone')->default('Asia/Jakarta');
            $table->boolean('is_published')->default(false);

            // For list cards like screenshot
            $table->string('summary_location')->nullable();   // e.g. "Pernikahan Floral"
            $table->json('summary_counts')->nullable();       // {"pengunjung":147,"ucapan":1,"rsvp":2}

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('invitations');
    }
};
