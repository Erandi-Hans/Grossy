<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Align the existing stocks table with the POS Stock CRUD schema without losing data.
     */
    public function up(): void
    {
        // Rename legacy 'code' column to 'sku' (compatible with MariaDB 10.4, MySQL 8+, and SQLite).
        if (Schema::hasColumn('stocks', 'code') && ! Schema::hasColumn('stocks', 'sku')) {
            $driver = Schema::getConnection()->getDriverName();

            if (in_array($driver, ['mysql', 'mariadb'], true)) {
                DB::statement('ALTER TABLE `stocks` CHANGE `code` `sku` VARCHAR(50) NOT NULL');
            } else {
                Schema::table('stocks', function (Blueprint $table) {
                    $table->renameColumn('code', 'sku');
                });
            }
        }

        Schema::table('stocks', function (Blueprint $table) {
            if (! Schema::hasColumn('stocks', 'category')) {
                $table->string('category', 100)->default('Groceries')->index()->after('name');
            }

            if (! Schema::hasColumn('stocks', 'unit')) {
                $table->string('unit', 30)->default('pcs')->after('category');
            }

            if (! Schema::hasColumn('stocks', 'cost_price')) {
                $table->decimal('cost_price', 10, 2)->default(0.00)->after('unit');
            }

            if (! Schema::hasColumn('stocks', 'expiry_date')) {
                $table->date('expiry_date')->nullable()->after('reorder_level');
            }

            if (! Schema::hasColumn('stocks', 'is_active')) {
                $table->boolean('is_active')->default(true)->index()->after('expiry_date');
            }
        });
    }

    /**
     * Reverse only the schema changes introduced by this migration.
     */
    public function down(): void
    {
        Schema::table('stocks', function (Blueprint $table) {
            if (Schema::hasColumn('stocks', 'is_active')) {
                $table->dropIndex(['is_active']);
                $table->dropColumn('is_active');
            }

            if (Schema::hasColumn('stocks', 'expiry_date')) {
                $table->dropColumn('expiry_date');
            }

            if (Schema::hasColumn('stocks', 'cost_price')) {
                $table->dropColumn('cost_price');
            }

            if (Schema::hasColumn('stocks', 'unit')) {
                $table->dropColumn('unit');
            }

            if (Schema::hasColumn('stocks', 'category')) {
                $table->dropIndex(['category']);
                $table->dropColumn('category');
            }
        });

        if (Schema::hasColumn('stocks', 'sku') && ! Schema::hasColumn('stocks', 'code')) {
            $driver = Schema::getConnection()->getDriverName();

            if (in_array($driver, ['mysql', 'mariadb'], true)) {
                DB::statement('ALTER TABLE `stocks` CHANGE `sku` `code` VARCHAR(50) NOT NULL');
            } else {
                Schema::table('stocks', function (Blueprint $table) {
                    $table->renameColumn('sku', 'code');
                });
            }
        }
    }
};