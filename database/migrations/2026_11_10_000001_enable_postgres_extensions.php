<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * PostGIS: geo search ("machines near me").
     * pg_trgm: fuzzy search of drink names (matching AI output to the catalog).
     */
    public function up(): void
    {
        Schema::ensureExtensionExists('postgis');
        Schema::ensureExtensionExists('pg_trgm');
    }

    /**
     * Extensions are left in place on rollback: other objects may depend on them.
     */
    public function down(): void
    {
        //
    }
};
