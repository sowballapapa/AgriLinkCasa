<?php

use App\Models\Category;
use App\Models\Producer;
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
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->string('product_title');
            $table->string('product_variety')->nullable();
            $table->string('product_description')->nullable();
            $table->string('product_image')->nullable();
            $table->decimal('product_quantity_available', 10, 2);
            $table->string('product_quantity_unit');
            $table->decimal('product_quantity_price_per_unit', 10, 2)->default(0);
            $table->date('product_harvest_date');
            $table->date('product_expiration_date');
            $table->string('product_gps_latitude')->nullable();
            $table->string('product_gps_longitude')->nullable();
            $table->foreignIdFor(Producer::class)->constrained()->cascadeOnDelete()->cascadeOnUpdate();
            $table->foreignIdFor(Category::class)->constrained()->cascadeOnDelete()->cascadeOnUpdate();
            $table->timestamps();
        });

        //Favorite Products
        Schema::create('favorite_products', function (Blueprint $table) {
            $table->foreignId('product_id')->constrained('products')->cascadeOnDelete()->cascadeOnUpdate();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete()->cascadeOnUpdate();
            $table->primary(['product_id', 'user_id']);
            $table->timestamps();
        });

        //Rating Products
        Schema::create('rating_products', function (Blueprint $table) {
            $table->foreignId('product_id')->constrained('products')->cascadeOnDelete()->cascadeOnUpdate();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete()->cascadeOnUpdate();
            $table->primary(['product_id', 'user_id']);
            $table->integer('rating');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('products');
        Schema::dropIfExists('favorite_products');
        Schema::dropIfExists('rating_products');
    }
};
