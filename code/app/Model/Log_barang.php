<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class Log_barang extends Model
{
    protected $fillable = ['id_barang', 'no_ref', 'qty', 'log'];

    public function get_barang()
    {
        return $this->hasone(Tb_stok::class, 'id', 'id_barang');
    }

    public function pengambilan()
    {
        return $this->belongsTo(Tb_pengambilan::class, 'no_ref', 'no_pengambilan');
    }

    public function permintaan()
    {
        return $this->belongsTo(Tb_permintaan::class, 'no_ref', 'no_permintaan');
    }
}
