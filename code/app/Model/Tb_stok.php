<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class Tb_stok extends Model
{
    protected $fillable = ['nama_barang', 'id_kla_3', 'kode_item', 'deskripsi', 'jenis_barang', 'kd_barang', 'qty_barang', 'qty_minimum', 'satuan', 'kd_area', 'del_stat', 'kategori', 'last_order'];

    public function get_sat_new()
    {
        return $this->hasone(TbSatuanNew::class, 'id', 'satuan');
    }

    public function get_klasifikasi3()
    {
        return $this->hasone(Klasifikasi3::class, 'id', 'id_kla_3');
    }

    public function get_list_pemakaian()
    {
        return $this->hasmany(TbPemakaian::class, 'id_barang', 'id');
    }
} 
