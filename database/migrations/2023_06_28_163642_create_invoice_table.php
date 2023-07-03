<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateInvoiceTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('invoice', function (Blueprint $table) {
            $table->increments('invoice_id');
            $table->float('sub_total');
            $table->date('date_recorded');
            $table->float('discount');
            $table->float('grand_total');
            $table->unsignedInteger('user_id');
            $table->unsignedInteger('customer_id');
            $table->timestamps();
            $table->foreign('user_id')->references('user_id')->on('staff');
            $table->foreign('customer_id')->references('customer_id')->on('customer');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('invoice');
    }
}

