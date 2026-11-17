<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();

            $table->foreignId('farmer_id')
                ->constrained('farmer_profiles')
                ->restrictOnDelete();

            $table->foreignId('category_id')
                ->constrained()
                ->restrictOnDelete();

            $table->string('name');
            $table->string('slug')->unique();
            $table->text('description')->nullable();

            $table->decimal('price', 15, 2);
            $table->string('unit', 30);
            $table->unsignedInteger('stock')->default(0);

            $table->string('status', 20)->default('draft');

            $table->timestamps();
            $table->softDeletes();

            $table->index(['category_id', 'status']);
            $table->index(['farmer_id', 'status']);
            $table->index(['price', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
