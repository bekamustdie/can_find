<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Drink catalog. Price lives in machine_drinks, not here:
     * the same drink costs differently in different machines.
     */
    public function up(): void
    {
        Schema::create('drinks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('company_id')->nullable()->constrained()->nullOnDelete();
            $table->string('name_ja');
            $table->string('name_en')->nullable();
            $table->integer('volume_ml')->nullable();
            $table->string('container')->nullable(); // can | pet | bottle | carton
            $table->string('category')->nullable(); // tea | coffee | water | soda | juice | sports | energy | other
            $table->string('jan_code', 13)->nullable()->unique(); // barcode
            $table->string('image_path')->nullable();
            $table->string('status')->default('pending')->index(); // pending | approved | rejected
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });

        // Trigram indexes for fuzzy name search (similarity(), ILIKE '%...%').
        DB::statement('CREATE INDEX drinks_name_ja_trgm_index ON drinks USING gin (name_ja gin_trgm_ops)');
        DB::statement('CREATE INDEX drinks_name_en_trgm_index ON drinks USING gin (name_en gin_trgm_ops)');
    }

    public function down(): void
    {
        Schema::dropIfExists('drinks');
    }
};
