<?php

use App\Models\ProducerType;
use App\Models\User;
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
        Schema::create('producers', function (Blueprint $table) {
            $table->id();
            $table->string('producer_title');
            $table->string('producer_description')->nullable();
            $table->string('producer_address');
            $table->string('producer_city');
            $table->string('producer_country');
            $table->longText('producer_main_products')->nullable();
            $table->decimal('producer_farm_size', 10, 4)->nullable(); //Hectares
            $table->string('producer_storage_capacity')->nullable();
            $table->string('producer_certifications')->nullable();
            $table->foreignIdFor(User::class)->constrained()->cascadeOnDelete()->cascadeOnUpdate();
            $table->foreignIdFor(ProducerType::class)->constrained()->cascadeOnDelete()->cascadeOnUpdate();
            $table->timestamps();
        });

        //Favorite Producers
        Schema::create('favorite_producers', function (Blueprint $table) {
            $table->foreignId('user_id')->constrained()->cascadeOnDelete()->cascadeOnUpdate();
            $table->foreignId('producer_id')->constrained()->cascadeOnDelete()->cascadeOnUpdate();
            $table->primary(['user_id', 'producer_id']);
            $table->timestamps();
        });

        //Rating Producers
        Schema::create('rating_producers', function (Blueprint $table) {
            $table->foreignId('producer_id')->constrained()->cascadeOnDelete()->cascadeOnUpdate();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete()->cascadeOnUpdate();
            $table->primary(['producer_id', 'user_id']);
            $table->integer('rating');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('producers');
        Schema::dropIfExists('favorite_producers');
        Schema::dropIfExists('rating_producers');
    }
};
