<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * One recognized drink slot on a submission photo.
     * Rows with is_confirmed = true and a bbox are ready-made training labels.
     */
    public function up(): void
    {
        Schema::create('submission_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('submission_id')->constrained()->cascadeOnDelete();
            $table->foreignId('submission_photo_id')->nullable()->constrained()->cascadeOnDelete();
            $table->foreignId('drink_id')->nullable()->constrained()->nullOnDelete(); // null until matched to the catalog
            $table->string('raw_name')->nullable(); // text as read from the label
            $table->integer('price_yen')->nullable();
            $table->string('temperature')->nullable(); // hot | cold
            $table->boolean('is_sold_out')->default(false);
            $table->decimal('confidence', 4, 3)->nullable();
            $table->jsonb('bbox')->nullable(); // {"x":0.21,"y":0.26,"w":0.08,"h":0.18}, normalized like YOLO
            $table->boolean('is_confirmed')->default(false); // confirmed or corrected by a human
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('submission_items');
    }
};
