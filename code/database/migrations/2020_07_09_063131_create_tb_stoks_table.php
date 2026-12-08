<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateTbStoksTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('tb_stoks', function (Blueprint $table) {
            $table->increments('id');
            $table->string('nama_barang', 300);
            $table->string('kd_barang', 20)->nullable();
            $table->string('jenis_barang',50)->nullable();
            $table->integer('qty_barang')->nullable();
            $table->integer('satuan')->nullable();
            $table->boolean('del_stat')->default(false);
            $table->enum('kd_area', ['P', 'G', 'K', 'C']);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('tb_stoks');
    }
}
