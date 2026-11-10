<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('price_history', function (Blueprint $table) {
            $table->id();
            $table->foreignId('machine_drink_id')->constrained()->cascadeOnDelete();
            $table->integer('price_yen');
            $table->timestamp('observed_at');
            $table->foreignId('submission_id')->nullable()->constrained()->nullOnDelete();

            $table->index(['machine_drink_id', 'observed_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('price_history');
    }
};
