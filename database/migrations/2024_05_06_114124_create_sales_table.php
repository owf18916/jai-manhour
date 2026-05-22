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
        Schema::create('sales', function (Blueprint $table) {
            $table->id();
            $table->string('Region');
            $table->string('Country');
            $table->string('ItemType');
            $table->string('SalesChannel');
            $table->string('OrderPriority');
            $table->string('OrderDate');
            $table->string('OrderID');
            $table->string('ShipDate');
            $table->string('UnitsSold');
            $table->string('UnitPrice');
            $table->string('UnitCost');
            $table->string('TotalRevenue');
            $table->string('TotalCost');
            $table->string('TotalProfit');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sales');
    }
};
