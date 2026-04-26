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
        Schema::create('reviews', function (Blueprint $table) {
            $table->id();
            $table->foreignId('company_id')->constrained()->cascadeOnDelete();
            $table->string('external_id')->nullable();
            $table->string('platform')->default('manual');
            $table->string('reviewer_name')->nullable();
            $table->text('review_text');
            $table->unsignedTinyInteger('rating')->nullable();
            $table->enum('sentiment', ['positive', 'neutral', 'negative'])->default('neutral');
            $table->unsignedTinyInteger('confidence_score')->default(0);
            $table->enum('status', ['new', 'pending', 'approved', 'posted'])->default('new');
            $table->text('ai_reply')->nullable();
            $table->timestamp('posted_at')->nullable();
            $table->timestamps();

            $table->index(['company_id', 'status']);
            $table->index('platform');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('reviews');
    }
};
