<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateProductTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('product', function (Blueprint $table) {
            $table->increments('product_id');
            $table->string('product_name', 100);
            $table->float('product_purchased_price');
            $table->unsignedInteger('category_id');
            $table->string('product_image', 100);
            $table->timestamps();
            // $table->unsignedInteger('inventory_id');

            $table->foreign('category_id')->references('category_id')->on('productCategory');
            // $table->foreign('inventory_id')->references('inventory_id')->on('inventory');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('product');
    }
}
