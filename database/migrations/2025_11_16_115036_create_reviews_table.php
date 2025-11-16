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
        Schema::create('reviews', function (Blueprint $table) {
            $table->id();
            $table->foreignId('stall_id')->constrained()->onDelete('cascade');
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->unsignedTinyInteger('rating'); // 1-5 overall rating
            $table->unsignedTinyInteger('quality_rating')->nullable(); // 1-5
            $table->unsignedTinyInteger('price_rating')->nullable(); // 1-5
            $table->unsignedTinyInteger('service_rating')->nullable(); // 1-5
            $table->unsignedTinyInteger('cleanliness_rating')->nullable(); // 1-5
            $table->text('review_text');
            $table->json('images')->nullable(); // array of image paths
            $table->integer('helpful_count')->default(0);
            $table->timestamps();

            // Index for performance
            $table->index('stall_id');
            $table->index(['stall_id', 'created_at']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('reviews');
    }
};
