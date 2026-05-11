<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('recommendations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('product_id')->constrained()->cascadeOnDelete();
            $table->decimal('relevance_score', 5, 2)->default(0);
            $table->string('reason')->nullable();
            $table->json('context')->nullable();
            $table->timestamps();

            $table->index(['user_id', 'relevance_score']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('recommendations');
    }
};
