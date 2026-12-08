<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateListPermintaansTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('list_permintaans', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('id_join')->unsigned();
            $table->integer('id_barang');
            $table->integer('qty_permintaan');
            $table->integer('qty_terima')->nullable();
            $table->string('nama_item');
            $table->string('sat_item');
            $table->boolean('acc')->default(true);
            $table->foreign('id_join')->references('id')->on('tb_permintaans')
            ->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('list_permintaans');
    }
}
