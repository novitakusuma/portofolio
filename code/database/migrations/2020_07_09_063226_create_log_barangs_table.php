<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateLogBarangsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('log_barangs', function (Blueprint $table) {
            $table->integer('id_barang')->unsigned();
            $table->string('no_ref');
            $table->integer('qty');
            $table->enum('log', ['IN', 'OUT']);
            $table->timestamps();
            $table->foreign('id_barang')->references('id')->on('tb_stoks')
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
        Schema::dropIfExists('log_barangs');
    }
}
