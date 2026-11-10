<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * What a machine currently sells and for how much.
     */
    public function up(): void
    {
        Schema::create('machine_drinks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('vending_machine_id')->constrained()->cascadeOnDelete();
            $table->foreignId('drink_id')->constrained()->cascadeOnDelete();
            $table->integer('price_yen')->nullable();
            $table->string('temperature')->default('cold'); // hot | cold (machines switch seasonally)
            $table->boolean('is_available')->default(true); // false = sold out
            $table->timestamp('last_seen_at')->nullable();
            $table->foreignId('source_submission_id')->nullable()->constrained('submissions')->nullOnDelete();
            $table->timestamps();

            $table->unique(['vending_machine_id', 'drink_id', 'temperature']);
            $table->index(['drink_id', 'price_yen']); // "where is this drink cheapest"
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('machine_drinks');
    }
};
