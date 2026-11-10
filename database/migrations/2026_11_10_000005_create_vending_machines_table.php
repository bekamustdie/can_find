<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('vending_machines', function (Blueprint $table) {
            $table->id();
            $table->foreignId('company_id')->nullable()->constrained()->nullOnDelete(); // operator
            $table->geography('location', subtype: 'point', srid: 4326);
            $table->string('address')->nullable();
            $table->string('landmark')->nullable(); // e.g. "next to the Lawson entrance"
            $table->jsonb('payment_methods')->default('[]'); // ["cash", "ic", "qr"]
            $table->boolean('is_indoor')->nullable();
            $table->string('status')->default('unconfirmed')->index(); // unconfirmed | active | removed
            $table->timestamp('last_verified_at')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();

            $table->spatialIndex('location'); // GIST index for ST_DWithin "near me"
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('vending_machines');
    }
};
