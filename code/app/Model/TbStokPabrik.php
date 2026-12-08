<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class TbStokPabrik extends Model
{
    protected $fillable = [
        'id_kla_3','qty_barang','qty_minimum','satuan','masa_pakai','kd_area','last_order','keterangan_barang','jenis_barang'
    ];

    public function get_sat()
    {
        return $this->hasone(TbSatuanNew::class, 'id', 'satuan');
    }

    public function get_masa_pakai()
    {
        return $this->hasone(ItemPeriods::class, 'id', 'masa_pakai');
    }

    public function get_list_permintaan()
    {
        return $this->hasmany(List_permintaan::class, 'id_barang', 'id');
    }

    public function get_list_pengambilan()
    {
        return $this->hasmany(List_pengambilan::class, 'id_barang', 'id');
    }

    public function get_nama_barang()
    {
        return $this->hasone(Klasifikasi3::class, 'id', 'id_kla_3');
    }
}