<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('review_comments', function (Blueprint $table) {
            $table->id();

            $table->foreignId('review_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->foreignId('user_id')
                ->constrained('users')
                ->restrictOnDelete();

            $table->foreignId('parent_id')
                ->nullable()
                ->constrained('review_comments')
                ->cascadeOnDelete();

            $table->text('body');

            $table->timestamps();

            $table->index(['review_id', 'parent_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('review_comments');
    }
};