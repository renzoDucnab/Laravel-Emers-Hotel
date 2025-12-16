<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateStoreItemInventoryTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('store_item_inventory', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('store_item_id');
            $table->integer('total_in')->default(0);
            $table->integer('total_out')->default(0);
            $table->timestamps();

            // Foreign key constraint
            $table->foreign('store_item_id')->references('id')->on('store_items')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('store_item_inventory');
    }
}
