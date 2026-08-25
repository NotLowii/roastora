<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('reviewer_reputations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->unique()->constrained()->cascadeOnDelete();
            $table->unsignedInteger('reputation_score')->default(0)->index();
            $table->unsignedInteger('reviews_completed')->default(0);
            $table->unsignedInteger('helpful_votes_received')->default(0);
            $table->string('reviewer_level')->default('new_critic')->index();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reviewer_reputations');
    }
};
