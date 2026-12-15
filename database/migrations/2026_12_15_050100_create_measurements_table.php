<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('measurements', function (Blueprint $table) {
            $table->id();
            $table->foreignId('child_id')->constrained('children')->cascadeOnDelete();
            $table->date('measured_at');
            $table->unsignedSmallInteger('age_in_days');
            $table->unsignedTinyInteger('age_in_months');
            $table->decimal('weight_kg', 5, 2);
            $table->decimal('length_height_cm', 5, 1);
            $table->enum('measurement_position', ['lying', 'standing']);
            $table->decimal('zscore_wfa', 5, 2)->nullable();
            $table->decimal('zscore_lhfa', 5, 2)->nullable();
            $table->decimal('zscore_wflh', 5, 2)->nullable();
            $table->string('category_wfa', 40)->nullable();
            $table->string('category_lhfa', 40)->nullable();
            $table->string('category_wflh', 40)->nullable();
            $table->enum('overall_severity', ['normal', 'attention', 'referral']);
            $table->timestamps();

            $table->unique(['child_id', 'measured_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('measurements');
    }
};
