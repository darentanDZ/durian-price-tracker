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
        Schema::create('stalls', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->text('description')->nullable();
            $table->string('address');
            $table->decimal('latitude', 10, 7)->nullable();
            $table->decimal('longitude', 10, 7)->nullable();
            $table->json('operating_hours')->nullable(); // structured hours data
            $table->string('contact_phone')->nullable();
            $table->json('contact_social')->nullable(); // social media links
            $table->json('amenities')->nullable(); // parking, seating, delivery
            $table->json('images')->nullable(); // array of image paths
            $table->boolean('is_verified')->default(false);
            $table->integer('verification_count')->default(0);
            $table->string('status')->default('active'); // active, pending, closed
            $table->foreignId('user_id')->constrained()->onDelete('cascade'); // creator
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('stalls');
    }
};
