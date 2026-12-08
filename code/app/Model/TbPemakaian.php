<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class TbPemakaian extends Model
{
    protected $fillable = [
        'id_line','id_barang','jumlah_max'
    ];

    public function get_barang()
    {
        return $this->hasone(TbStokPabrik::class, 'id', 'id_barang');
    }

    public function get_kode_line()
    {
        return $this->hasone(Lines::class, 'id', 'id_line');
    }
}