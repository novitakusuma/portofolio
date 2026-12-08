<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class TbListPengambilanNew extends Model
{
    
    public $timestamps = false;
    protected $fillable = ['join_id', 'id_barang', 'kategori', 'qty_pengambilan'];

    public function Tb_pengambilan()
    {
        return $this->BelongTo(TbPengambilanNew::class);
    }

    public function get_brg()
    {
        return $this->hasone(TbStokPabrik::class ,'id', 'id_barang');
    }

    public function get_parent()
    {
        return $this->hasone(TbPengambilanNew::class, 'id', 'join_id');
    }
}
