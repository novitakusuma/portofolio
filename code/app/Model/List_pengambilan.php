<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class List_pengambilan extends Model
{
    public $timestamps = false;
    protected $fillable = ['join_id', 'id_barang', 'qty_pengambilan', 'nama_item', 'sat_item', 'keterangan'];

    public function Tb_pengambilan()
    {
        return $this->BelongTo(Tb_pengambilan::class);
    }

    public function get_brg()
    {
        return $this->hasone(Tb_stok::class ,'id', 'id_barang');
    }

    public function get_parent()
    {
        return $this->hasone(Tb_pengambilan::class, 'id', 'join_id');
    }
}
