<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * A crowdsourced submission: photo(s) + location, checked by AI and/or a moderator.
     */
    public function up(): void
    {
        Schema::create('submissions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('vending_machine_id')->nullable()->constrained()->nullOnDelete(); // set once matched
            $table->geography('location', subtype: 'point', srid: 4326); // where the user was
            $table->float('gps_accuracy_m')->nullable();
            $table->string('status')->default('pending'); // pending | processing | approved | needs_review | rejected
            $table->string('recognizer')->nullable(); // which model produced ai_result, e.g. "claude-haiku-5-5" or "own-v1"
            $table->jsonb('ai_result')->nullable(); // raw AI output, kept for debugging and training
            $table->decimal('ai_confidence', 4, 3)->nullable(); // 0.000 - 1.000
            $table->jsonb('final_result')->nullable(); // after user/moderator corrections
            $table->foreignId('reviewed_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('reviewed_at')->nullable();
            $table->text('rejection_reason')->nullable();
            $table->timestamps();

            $table->index(['status', 'created_at']); // moderation queue
            $table->spatialIndex('location');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('submissions');
    }
};
