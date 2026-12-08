<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class TbListPermintaanNew extends Model
{
    
    public $timestamps = false;
    protected $fillable = ['id_join', 'id_barang', 'qty_permintaan', 'qty_terima', 'nama_item', 'acc', 'kategori', 'gambar', 'closed', 'spesifikasi', 'nama_lain', 'diminta_oleh', 'id_line'];

    public function Tb_permintaan()
    {
        return $this->BelongTo(TbPermintaanNew::class); 
    }

    public function get_brg()
    {
        return $this->hasone(TbStokPabrik::class ,'id', 'id_barang');
    }

    public function get_parent()
    {
        return $this->hasone(TbPermintaanNew::class, 'id', 'id_join');
    }

    public function get_ppic()
    {
        return $this->hasone(Ppic::class, 'id', 'diminta_oleh');
    }
}
