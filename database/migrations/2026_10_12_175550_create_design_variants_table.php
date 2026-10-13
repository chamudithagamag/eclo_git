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
        Schema::create('design_variants', function (Blueprint $table) {
            $table->id();

            $table->foreignId('design_id')
                ->constrained('designs')
                ->cascadeOnDelete();

            $table->string('size');
            $table->string('color');
            $table->unsignedInteger('quantity')->default(0);
            $table->unsignedInteger('reorder_level')->default(0);

            $table->timestamps();

            $table->unique(['design_id', 'size', 'color']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('design_variants');
    }
};
