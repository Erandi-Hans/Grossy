<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('stocks', 'category_id')) {
            Schema::table('stocks', function (Blueprint $table) {
                $table->foreignId('category_id')
                    ->nullable()
                    ->after('name')
                    ->constrained('categories')
                    ->restrictOnDelete();
            });
        }

        // Backfill legacy string categories into the normalized categories table.
        if (Schema::hasColumn('stocks', 'category')) {
            $legacyNames = DB::table('stocks')
                ->whereNotNull('category')
                ->where('category', '!=', '')
                ->distinct()
                ->pluck('category');

            foreach ($legacyNames as $rawName) {
                $cleanName = trim((string) $rawName);
                if ($cleanName === '') {
                    continue;
                }

                $slug = Str::slug($cleanName) ?: 'category-' . substr(md5($cleanName), 0, 8);

                $categoryId = DB::table('categories')->where('slug', $slug)->value('id');

                if (! $categoryId) {
                    $categoryId = DB::table('categories')->insertGetId([
                        'name'       => Str::limit($cleanName, 100, ''),
                        'slug'       => Str::limit($slug, 120, ''),
                        'is_active'  => true,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                }

                DB::table('stocks')
                    ->where('category', $rawName)
                    ->whereNull('category_id')
                    ->update(['category_id' => $categoryId]);
            }

            // Drop the legacy index and text column after backfill.
            Schema::table('stocks', function (Blueprint $table) {
                if (Schema::hasIndex('stocks', ['category'], 'index')) {
                    $table->dropIndex(['category']);
                }
            });

            Schema::table('stocks', function (Blueprint $table) {
                $table->dropColumn('category');
            });
        }
    }

    public function down(): void
    {
        if (! Schema::hasColumn('stocks', 'category')) {
            Schema::table('stocks', function (Blueprint $table) {
                $table->string('category', 100)->default('Groceries')->index()->after('name');
            });

            // Restore category names before removing the foreign key.
            $categories = DB::table('categories')->pluck('name', 'id');

            foreach ($categories as $id => $name) {
                DB::table('stocks')
                    ->where('category_id', $id)
                    ->update(['category' => Str::limit((string) $name, 100, '')]);
            }
        }

        if (Schema::hasColumn('stocks', 'category_id')) {
            Schema::table('stocks', function (Blueprint $table) {
                if (Schema::getConnection()->getDriverName() !== 'sqlite') {
                    $table->dropForeign(['category_id']);
                }
                $table->dropColumn('category_id');
            });
        }
    }
};