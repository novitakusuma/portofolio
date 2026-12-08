<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateListPengambilansTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('list_pengambilans', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('join_id')->unsigned();
            $table->integer('id_barang');
            $table->integer('qty_pengambilan');
            $table->string('nama_item');
            $table->string('sat_item');
            $table->foreign('join_id')->references('id')->on('tb_pengambilans')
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
        Schema::dropIfExists('list_pengambilans');
    }
}