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
        Schema::create('tours', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('slug')->unique();
            $table->text('description')->nullable();
            $table->decimal('price', 10, 2)->default(0);
            $table->string('location')->nullable();
            $table->unsignedInteger('duration')->default(1);
            $table->string('duration_text', 100)->nullable();
            $table->unsignedInteger('max_people')->default(1);
            $table->enum('status', ['DRAFT', 'ACTIVE'])->default('DRAFT');
            $table->string('image_url', 500)->nullable();
            $table->string('transport', 100)->nullable();
            $table->string('departure_note')->nullable();
            $table->string('tagline')->nullable();
            $table->string('badge', 100)->nullable();
            $table->string('season', 100)->nullable();
            $table->string('departure_schedule')->nullable();
            $table->string('meeting_point')->nullable();
            $table->text('curator_note')->nullable();
            $table->string('curator_name')->nullable();
            $table->json('included_items')->nullable();
            $table->json('promise_items')->nullable();
            $table->json('overview_cards')->nullable();
            $table->json('highlights')->nullable();
            $table->json('itinerary')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tours');
    }
};
