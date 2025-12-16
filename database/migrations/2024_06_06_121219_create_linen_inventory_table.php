<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateLinenInventoryTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('linen_inventory', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('linen_id');
            $table->integer('total_in')->default(0);
            $table->integer('total_out')->default(0);
            $table->timestamps();
        
            // Foreign key constraint
            $table->foreign('linen_id')->references('id')->on('linens')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('linen_inventory');
    }
}
