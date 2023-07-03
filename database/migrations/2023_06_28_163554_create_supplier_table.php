<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSupplierTable extends Migration{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('supplier', function (Blueprint $table) {
            $table->increments('supplier_id');
            $table->string('supplier_code', 100);
            $table->string('supplier_name', 100);
            $table->string('supplier_contact', 100);
            $table->string('supplier_address', 255);
            $table->string('supplier_email',100);
            $table->unsignedInteger('user_id');
            $table->timestamps();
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
        Schema::dropIfExists('supplier');
    }
}
