<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('stocks', function (Blueprint $table) {

            $table->id();
            $table->string('sku', 50)->unique();
            $table->string('name');
            $table->string('category', 100)->index();
            $table->string('unit', 30)->default('pcs');
            $table->decimal('cost_price', 10, 2)->default(0.00);
            $table->decimal('unit_price', 10, 2);
            $table->unsignedInteger('quantity')->default(0);
            $table->unsignedInteger('reorder_level')->default(10);
            $table->string('image',255)->nullable();
            $table->string('description',255)->nullable();
            $table->date('expiry_date')->nullable();
            $table->boolean('is_active')->default(true)->index();
            $table->timestamps();

            //Foreign key(if user delete,it will be null)
            $table->foreignId('created_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();
        
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('stocks');
    }
};
