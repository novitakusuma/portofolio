<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateTbPermintaansTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('tb_permintaans', function (Blueprint $table) {
            $table->increments('id');
            $table->string('no_permintaan');
            $table->date('tgl_permintaan');
            $table->string('dibuat_oleh');
            $table->string('diminta_oleh');
            $table->string('departemen');
            $table->string('lok_area', 1);
            $table->text('keterangan')->nullable();
            $table->integer('status')->default(1);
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
        Schema::dropIfExists('tb_permintaans');
    }
}