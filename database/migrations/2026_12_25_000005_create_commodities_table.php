<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('commodities', function (Blueprint $table) {
            $table->id();
            $table->foreignId('study_program_id')->nullable()->constrained()->nullOnDelete();
            $table->string('name', 150);
            $table->string('slug')->unique();
            $table->string('latin_name', 150)->nullable();
            $table->string('variety', 100)->nullable();
            $table->string('category', 20);
            $table->string('garden_block', 20);
            $table->decimal('area_m2', 10, 2)->nullable();
            $table->string('planting_season', 100)->nullable();
            $table->date('planted_at')->nullable();
            $table->date('harvest_estimate_at')->nullable();
            $table->string('growth_status', 20);
            $table->text('description');
            $table->string('image_path')->nullable();
            $table->boolean('is_published')->default(false);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('commodities');
    }
};
