<?php

use App\Models\CallOfTendersStatus;
use App\Models\Category;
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
        Schema::create('call_of_tenders', function (Blueprint $table) {
            $table->id();
            $table->string('call_of_tender_title');
            $table->text('call_of_tender_description')->nullable();
            $table->decimal('quantity_required', 10, 2);
            $table->string('quantity_unit');
            $table->decimal('budget_max', 10, 2);
            $table->date('deadline_date');
            $table->foreignIdFor(Category::class)->constrained()->cascadeOnDelete()->cascadeOnUpdate();
            $table->foreignIdFor(CallOfTendersStatus::class)->constrained()->cascadeOnDelete()->cascadeOnUpdate();
            $table->timestamps();
        });

        //tenders_offers
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('call_of_tenders');
    }
};
