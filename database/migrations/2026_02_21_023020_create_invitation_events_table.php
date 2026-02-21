<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('invitation_events', function (Blueprint $table) {
            $table->id();
            $table->foreignId('invitation_id')->constrained()->cascadeOnDelete();
            $table->string('type'); // Akad, Resepsi, Ngunduh Mantu, etc.
            $table->date('date');
            $table->time('start_time');
            $table->time('end_time')->nullable();
            $table->string('location_name');
            $table->text('location_address');
            $table->string('location_url')->nullable(); // Google Maps link
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('invitation_events');
    }
};
