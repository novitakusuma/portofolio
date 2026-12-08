<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class History_barang extends Model
{
    protected $fillable = ['id_barang','qty','kategori','keterangan','created_by','id_line'];

    public function get_brg()
    {
        return $this->hasone(Tb_stok::class ,'id', 'id_barang');
    }
} 
