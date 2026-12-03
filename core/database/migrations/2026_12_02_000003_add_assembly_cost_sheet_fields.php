<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        foreach (['production_expense_categories', 'part_production_expenses', 'product_assembly_expenses'] as $tableName) {
            Schema::table($tableName, function (Blueprint $table): void {
                $table->string('cost_sheet_group', 30)->nullable();
            });
        }

        Schema::table('product_assembly_batches', function (Blueprint $table): void {
            $table->json('cost_sheet_prices')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('product_assembly_batches', function (Blueprint $table): void {
            $table->dropColumn('cost_sheet_prices');
        });

        foreach (['production_expense_categories', 'part_production_expenses', 'product_assembly_expenses'] as $tableName) {
            Schema::table($tableName, function (Blueprint $table): void {
                $table->dropColumn('cost_sheet_group');
            });
        }
    }
};
