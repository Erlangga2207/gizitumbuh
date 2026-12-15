<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('articles', function (Blueprint $table) {
            $table->id();
            $table->string('slug', 160)->unique();
            $table->string('title', 160);
            $table->string('topic', 40);
            $table->string('excerpt', 300);
            $table->longText('body');
            $table->unsignedTinyInteger('reading_minutes')->default(1);
            $table->enum('status', ['draft', 'published'])->default('draft');
            $table->timestamp('published_at')->nullable();
            $table->foreignId('author_id')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();

            $table->index(['status', 'published_at']);
        });

        Schema::create('article_sources', function (Blueprint $table) {
            $table->id();
            $table->foreignId('article_id')->constrained()->cascadeOnDelete();
            $table->string('title', 200);
            $table->string('publisher', 120);
            $table->string('url', 500);
            $table->timestamps();
        });

        Schema::create('category_article', function (Blueprint $table) {
            $table->id();
            $table->enum('indicator', ['wfa', 'lhfa', 'wflh']);
            $table->string('category_code', 40);
            $table->foreignId('article_id')->constrained()->cascadeOnDelete();
            $table->unsignedTinyInteger('sort_order')->default(0);
            $table->timestamps();

            $table->unique(['indicator', 'category_code', 'article_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('category_article');
        Schema::dropIfExists('article_sources');
        Schema::dropIfExists('articles');
    }
};
