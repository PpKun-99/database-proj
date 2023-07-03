<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateInventoryTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('inventory', function (Blueprint $table) {
            $table->increments('inventory_id');
            $table->integer('product_id');
            $table->integer('quantity');
            $table->float('product_sold_price');
            $table->date('purchasing_date');
            // $table->float('product_discount');
            $table->unsignedInteger('supplier_id');
            $table->unsignedInteger('unit_id');
            $table->unsignedInteger('user_id');
            $table->timestamps();

            $table->foreign('supplier_id')->references('supplier_id')->on('supplier');
            $table->foreign('unit_id')->references('unit_id')->on('productUnit');
            $table->foreign('user_id')->references('user_id')->on('staff');

        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('inventory');
    }
}

