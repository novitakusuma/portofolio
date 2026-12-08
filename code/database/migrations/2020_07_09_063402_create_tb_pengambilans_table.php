<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateTbPengambilansTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('tb_pengambilans', function (Blueprint $table) {
            $table->increments('id');
            $table->string('no_pengambilan');
            $table->date('tgl_pengambilan');
            $table->string('dibuat_oleh');
            $table->string('diminta_oleh');
            $table->string('departemen');
            $table->string('lok_area', 1);
            $table->boolean('status')->default(true);
            $table->text('keterangan')->nullable();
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
        Schema::dropIfExists('tb_pengambilans');
    }
}
