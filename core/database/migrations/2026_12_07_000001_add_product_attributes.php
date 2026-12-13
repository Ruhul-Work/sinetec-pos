<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('product_attributes', function (Blueprint $table): void {
            $table->id();
            $table->string('kind', 15);
            $table->string('name', 120);
            $table->string('name_key', 120);
            $table->unique(['kind', 'name_key']);
            $table->timestamps();
        });

        Schema::table('finished_products', function (Blueprint $table): void {
            foreach (['model_id', 'type_id', 'color_id'] as $column) {
                $table->foreignId($column)->nullable()->constrained('product_attributes')->restrictOnDelete();
            }
        });
    }

    public function down(): void
    {
        Schema::table('finished_products', function (Blueprint $table): void {
            foreach (['model_id', 'type_id', 'color_id'] as $column) {
                $table->dropConstrainedForeignId($column);
            }
        });
        Schema::dropIfExists('product_attributes');
    }
};
