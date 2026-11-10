<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('submission_photos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('submission_id')->constrained()->cascadeOnDelete();
            $table->string('disk')->default('local');
            $table->string('path');
            $table->integer('width')->nullable();
            $table->integer('height')->nullable();
            $table->timestamp('taken_at')->nullable(); // from EXIF
            $table->geography('exif_location', subtype: 'point', srid: 4326)->nullable(); // from EXIF, to cross-check GPS
            $table->string('perceptual_hash', 32)->nullable()->index(); // duplicate detection
            $table->boolean('training_consent')->default(false); // user agreed photo may be used for model training
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('submission_photos');
    }
};
