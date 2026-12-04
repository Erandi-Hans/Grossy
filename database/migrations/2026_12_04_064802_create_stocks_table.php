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
            $table->string('code',20)->unique();
            $table->string('name',100);
            $table->unsignedInteger('quantity')->default(0);
            $table->decimal('unit_price',10,2);
            $table->unsignedInteger('reorder_level')->default(10);
            $table->string('image',255)->nullable();
            $table->string('description',255)->nullable();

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
