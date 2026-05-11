<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ai_product_bundles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('name');
            $table->decimal('confidence_score', 5, 2)->default(0);
            $table->text('reason')->nullable();
            $table->json('product_ids')->nullable();
            $table->json('meta')->nullable();
            $table->timestamps();

            $table->index(['user_id', 'confidence_score']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ai_product_bundles');
    }
};

