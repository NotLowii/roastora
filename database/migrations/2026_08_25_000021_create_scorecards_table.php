<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('scorecards', function (Blueprint $table) {
            $table->id();
            $table->foreignId('project_version_id')->constrained()->cascadeOnDelete();
            $table->decimal('overall_score', 5, 2)->nullable();
            $table->string('image_path')->nullable();
            $table->string('share_token')->unique();
            $table->boolean('is_public')->default(false)->index();
            $table->timestamp('generated_at')->nullable()->index();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('scorecards');
    }
};
