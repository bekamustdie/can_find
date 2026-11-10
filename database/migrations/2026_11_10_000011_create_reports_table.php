<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * User reports: "machine is gone", "wrong price", "sold out"...
     */
    public function up(): void
    {
        Schema::create('reports', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('vending_machine_id')->constrained()->cascadeOnDelete();
            $table->foreignId('machine_drink_id')->nullable()->constrained()->cascadeOnDelete();
            $table->string('type'); // machine_missing | wrong_location | wrong_price | sold_out | other
            $table->text('comment')->nullable();
            $table->string('status')->default('open'); // open | resolved | dismissed
            $table->foreignId('resolved_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('resolved_at')->nullable();
            $table->timestamps();

            $table->index(['status', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reports');
    }
};
