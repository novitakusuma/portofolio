<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class TbDetailStok extends Model
{
    protected $fillable = [
        'id_barang','nomor_asset','service_berkala','waktu_service','pajak','tanggal_jatuh_tempo','kondisi_barang','detail_barang','status','sn'
    ];

    public function get_stok()
    {
        return $this->hasone(TbStokPabrik::class, 'id', 'id_barang');
    }
}