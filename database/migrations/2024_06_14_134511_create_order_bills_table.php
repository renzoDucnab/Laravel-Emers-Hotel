<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateOrderBillsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('order_bills', function (Blueprint $table) {
            $table->increments('id');
            $table->text('order_ids');
            $table->unsignedInteger('employee_id');
            $table->unsignedInteger('room_booking_id');
            $table->string('grand_total', 20);
            $table->integer('total_purchase_item')->default(0);
            $table->integer('discount')->default(0);
            $table->boolean('status')->default(false); // 0 for payment or 1 paid
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('order_bills');
    }
}
