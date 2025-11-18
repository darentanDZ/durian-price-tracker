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
        Schema::table('price_entries', function (Blueprint $table) {
            // Price type: official (from authorities/admin), verified_seller (from verified sellers), crowdsourced (from regular users)
            $table->enum('price_type', ['official', 'verified_seller', 'crowdsourced'])->default('crowdsourced')->after('is_verified');

            // Source type: customer, seller, admin
            $table->enum('source_type', ['customer', 'seller', 'admin'])->default('customer')->after('price_type');

            // Notes from admin/verifier
            $table->text('admin_notes')->nullable()->after('quality_notes');

            // Add index
            $table->index('price_type');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('price_entries', function (Blueprint $table) {
            $table->dropColumn(['price_type', 'source_type', 'admin_notes']);
        });
    }
};
