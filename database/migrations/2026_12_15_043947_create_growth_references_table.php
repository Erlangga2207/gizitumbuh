<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('growth_references', function (Blueprint $table) {
            $table->id();
            $table->enum('indicator', ['wfa', 'lhfa', 'wfl', 'wfh']);
            $table->enum('sex', ['male', 'female']);
            $table->enum('measure', ['any', 'length', 'height']);
            $table->decimal('x', 5, 1);
            $table->decimal('l', 9, 5);
            $table->decimal('m', 9, 4);
            $table->decimal('s', 9, 5);
            foreach (['sd3neg', 'sd2neg', 'sd1neg', 'sd0', 'sd1', 'sd2', 'sd3'] as $column) {
                $table->decimal($column, 6, 1);
            }

            $table->unique(['indicator', 'sex', 'measure', 'x']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('growth_references');
    }
};
