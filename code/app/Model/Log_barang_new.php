<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class Log_barang_new extends Model
{
    protected $fillable = ['id_barang', 'no_ref', 'qty', 'log'];

    public function get_barang()
    {
        return $this->hasone(TbStokPabrik::class, 'id', 'id_barang');
    }

    public function get_ref_pengambilan()
    {
        return $this->hasone(Tb_pengambilan::class, 'no_pengambilan', 'no_ref');
    }
} 
