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
        Schema::create('price_entries', function (Blueprint $table) {
            $table->id();
            $table->foreignId('stall_id')->constrained()->onDelete('cascade');
            $table->foreignId('variety_id')->constrained('durian_varieties')->onDelete('cascade');
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->decimal('price_per_kg', 10, 2)->nullable();
            $table->decimal('price_per_fruit', 10, 2)->nullable();
            $table->string('currency', 3)->default('MYR');
            $table->text('quality_notes')->nullable();
            $table->string('proof_image')->nullable();
            $table->boolean('is_verified')->default(false);
            $table->decimal('latitude', 10, 7)->nullable();
            $table->decimal('longitude', 10, 7)->nullable();
            $table->timestamp('reported_at')->useCurrent();
            $table->timestamps();

            // Indexes for performance
            $table->index('reported_at');
            $table->index(['variety_id', 'reported_at']);
            $table->index(['stall_id', 'reported_at']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('price_entries');
    }
};
