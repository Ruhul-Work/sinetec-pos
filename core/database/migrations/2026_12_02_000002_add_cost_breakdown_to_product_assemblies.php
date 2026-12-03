<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('product_assembly_expenses', function (Blueprint $table): void {
            $table->decimal('unit_rate', 20, 6)->nullable();
            $table->decimal('cost_quantity', 20, 6)->nullable();
            $table->string('category_name')->nullable();
        });

        Schema::table('product_assembly_consumptions', function (Blueprint $table): void {
            $table->json('inherited_cost_breakdown')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('product_assembly_consumptions', function (Blueprint $table): void {
            $table->dropColumn('inherited_cost_breakdown');
        });

        Schema::table('product_assembly_expenses', function (Blueprint $table): void {
            $table->dropColumn(['unit_rate', 'cost_quantity', 'category_name']);
        });
    }
};
