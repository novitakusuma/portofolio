<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class TbPengambilanNew extends Model
{
    protected $fillable = ['no_pengambilan', 'tgl_pengambilan', 'dibuat_oleh', 'ppic', 'kode_line', 'lok_area', 'keterangan', 'status'];

    public function get_list()
    {
        return $this->hasmany(TbListPengambilanNew::class, 'join_id', 'id');
    }

    public function get_kode_line()
    {
        return $this->hasOne(Lines::class, 'id','kode_line');
    }

    public function get_sku()
    {
        return $this->hasmany(Sku::class, 'no_ref','no_pengambilan');
    }

    public function get_ppic()
    {
        return $this->hasone(Ppic::class ,'id', 'ppic');
    }
} 
