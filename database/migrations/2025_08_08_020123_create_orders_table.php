<?php

use App\Models\Buyer;
use App\Models\OrderStatus;
use App\Models\Product;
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
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->foreignIdFor(Buyer::class)->constrained()->cascadeOnDelete()->cascadeOnUpdate();
            $table->foreignIdFor(Product::class)->constrained()->cascadeOnDelete()->cascadeOnUpdate();
            $table->integer('order_quantity');
            $table->integer('order_unit_price');
            $table->string('order_unit');
            $table->dateTime('order_date');
            $table->date('order_expiration_date');
            $table->foreignIdFor(OrderStatus::class)->constrained()->cascadeOnDelete()->cascadeOnUpdate();
            $table->timestamps();
        });

        //orders_callOfTenders
        Schema::create('orders_call_of_tenders', function (Blueprint $table) {
            $table->foreignId('order_id')->constrained('orders')->cascadeOnDelete()->cascadeOnUpdate();
            $table->foreignId('call_of_tenders_id')->constrained('call_of_tenders')->cascadeOnDelete()->cascadeOnUpdate();
            $table->primary(['order_id', 'call_of_tenders_id']);
            $table->text('notes')->nullable();
            $table->timestamps();
        });

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('orders');
        Schema::dropIfExists('orders_call_of_tenders');
    }
};
