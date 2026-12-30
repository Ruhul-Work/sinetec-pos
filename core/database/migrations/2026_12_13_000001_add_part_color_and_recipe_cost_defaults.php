<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('parts', function (Blueprint $table): void {
            $table->foreignId('color_id')->nullable()->constrained('product_attributes')->restrictOnDelete();
        });
        Schema::table('part_boms', function (Blueprint $table): void {
            $table->decimal('labour_unit_rate', 20, 6)->nullable();
            $table->decimal('electricity_unit_rate', 20, 6)->nullable();
        });
        foreach (['part_production_batches', 'product_assembly_batches'] as $tableName) {
            Schema::table($tableName, function (Blueprint $table): void {
                $table->uuid('creation_token')->nullable()->unique();
            });
        }
    }

    public function down(): void
    {
        foreach (['part_production_batches', 'product_assembly_batches'] as $tableName) {
            Schema::table($tableName, function (Blueprint $table): void {
                $table->dropUnique(['creation_token']);
                $table->dropColumn('creation_token');
            });
        }
        Schema::table('part_boms', function (Blueprint $table): void {
            $table->dropColumn(['labour_unit_rate', 'electricity_unit_rate']);
        });
        Schema::table('parts', function (Blueprint $table): void {
            $table->dropConstrainedForeignId('color_id');
        });
    }
};
