<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class List_permintaan extends Model
{
    public $timestamps = false;
    protected $fillable = ['id_join', 'id_barang', 'qty_permintaan', 'qty_terima', 'nama_item', 'sat_item', 'acc', 'gambar', 'closed', 'spesifikasi', 'diminta_oleh', 'id_line'];

    public function Tb_permintaan()
    {
        return $this->BelongTo(Tb_permintaan::class);
    }

    public function get_brg()
    {
        return $this->hasone(Tb_stok::class ,'id', 'id_barang');
    }

    public function get_parent()
    {
        return $this->hasone(Tb_permintaan::class, 'id', 'id_join');
    }

    public function get_ppic()
    {
        return $this->hasone(Ppic::class, 'id', 'diminta_oleh');
    }
}
