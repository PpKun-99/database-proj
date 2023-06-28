unit

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;


class CreateUnitTable extends Migration{

/**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('productUnit', function (Blueprint $table) {
            $table->increments('unit_id');
            $table->string('unit_name',100);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('productUnit');
    }
}
