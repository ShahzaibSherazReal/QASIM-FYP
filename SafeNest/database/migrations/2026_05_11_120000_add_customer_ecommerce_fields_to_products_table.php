<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->string('brand')->nullable()->after('category_id')->index();
            $table->string('environment')->default('indoor')->after('brand'); // indoor|outdoor|both
            $table->string('connectivity')->default('wireless')->after('environment'); // wired|wireless|both
            $table->json('smart_features')->nullable()->after('specs');
        });
    }

    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn(['brand', 'environment', 'connectivity', 'smart_features']);
        });
    }
};

