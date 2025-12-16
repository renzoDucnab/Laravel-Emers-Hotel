<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateRestaurantItemInventoryTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('restaurant_item_inventory', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('restaurant_item_id');
            $table->integer('total_in')->default(0);
            $table->integer('total_out')->default(0);
            $table->timestamps();
        
            // Foreign key constraint
            $table->foreign('restaurant_item_id')->references('id')->on('restaurant_items')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('restaurant_item_inventory');
    }
}
