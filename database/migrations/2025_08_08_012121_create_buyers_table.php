<?php

use App\Models\BuyerType;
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
        Schema::create('buyers', function (Blueprint $table) {
            $table->id();
            $table->string('buyer_title');
            $table->string('buyer_description')->nullable();
            $table->string('buyer_address')->nullable();
            $table->string('buyer_city')->nullable();
            $table->string('buyer_country')->nullable();
            $table->foreignIdFor(BuyerType::class)->constrained()->cascadeOnDelete()->cascadeOnUpdate();
            $table->foreignIdFor(User::class)->constrained()->cascadeOnDelete()->cascadeOnUpdate();
            $table->timestamps();
        });

        //Favorite Buyers
        Schema::create('favorite_buyers', function (Blueprint $table) {
            $table->foreignId('buyer_id')->constrained('buyers')->cascadeOnDelete()->cascadeOnUpdate();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete()->cascadeOnUpdate();
            $table->primary(['buyer_id', 'user_id']);
            $table->timestamps();
        });

        //Rating Buyers
        Schema::create('rating_buyers', function (Blueprint $table) {
            $table->foreignId('buyer_id')->constrained('buyers')->cascadeOnDelete()->cascadeOnUpdate();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete()->cascadeOnUpdate();
            $table->primary(['buyer_id', 'user_id']);
            $table->integer('rating');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('buyers');
        Schema::dropIfExists('favorite_buyers');
        Schema::dropIfExists('rating_buyers');
    }
};
