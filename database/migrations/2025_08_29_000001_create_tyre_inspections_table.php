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
        Schema::create('tyre_inspections', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tyre_id')->constrained()->onDelete('cascade');
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('photo_path');
            $table->json('ai_analysis')->nullable();
            $table->json('predictions')->nullable();
            $table->integer('wear_percentage')->default(0);
            $table->integer('condition_score')->default(0);
            $table->integer('km_remaining')->default(0);
            $table->string('status')->default('unknown');
            $table->text('notes')->nullable();
            $table->timestamp('inspection_date');
            $table->timestamps();

            $table->index(['tyre_id', 'inspection_date']);
            $table->index('status');
            $table->index('inspection_date');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tyre_inspections');
    }
};
