<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        foreach (['part_production_batches', 'product_assembly_batches'] as $tableName) {
            Schema::table($tableName, function (Blueprint $table): void {
                $table->boolean('excludes_non_production_overhead')->default(false);
            });
        }
    }

    public function down(): void
    {
        foreach (['part_production_batches', 'product_assembly_batches'] as $tableName) {
            Schema::table($tableName, function (Blueprint $table): void {
                $table->dropColumn('excludes_non_production_overhead');
            });
        }
    }
};
