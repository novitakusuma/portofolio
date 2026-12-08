<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class Sku extends Model
{
    protected $fillable = ['id_line','no_ref','id_barang','no_urut','kode_sku','tanggal_pengambilan','created_by'];

    public function get_line()
    {
        return $this->hasOne(Lines::class, 'id','id_line');
    }

    public function get_brg()
    {
        return $this->hasone(TbStokPabrik::class ,'id', 'id_barang');
    } 
}