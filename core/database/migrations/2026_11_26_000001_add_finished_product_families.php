<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('finished_product_families', function (Blueprint $table): void {
            $table->id();
            $table->string('name', 160);
            $table->string('name_key', 160)->unique();
            $table->timestamps();
        });

        Schema::table('finished_products', function (Blueprint $table): void {
            $table->foreignId('finished_product_family_id')->nullable()
                ->constrained('finished_product_families')->restrictOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('finished_products', function (Blueprint $table): void {
            $table->dropConstrainedForeignId('finished_product_family_id');
        });

        Schema::dropIfExists('finished_product_families');
    }
};
