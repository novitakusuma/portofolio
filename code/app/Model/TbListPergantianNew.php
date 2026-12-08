<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class TbListPergantianNew extends Model
{
    
    public $timestamps = false;
    protected $fillable = ['join_id', 'id_barang_sku', 'keterangan_kondisi', 'foto_kondisi'];

    public function get_sku()
    {
        return $this->hasone(Sku::class ,'id', 'id_barang_sku');
    }

    public function get_parent()
    {
        return $this->hasone(TbPengambilanNew::class, 'id', 'join_id');
    }
}
