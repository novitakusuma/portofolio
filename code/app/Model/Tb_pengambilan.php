<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class Tb_pengambilan extends Model
{
    protected $fillable = ['no_pengambilan', 'tgl_pengambilan', 'dibuat_oleh', 'diminta_oleh', 'departemen', 'lok_area', 'keterangan', 'status','id_line'];

    public function get_list()
    {
        return $this->hasmany(List_pengambilan::class, 'join_id', 'id');
    }

    public function get_line()
    {
        return $this->hasOne(Lines::class, 'id','id_line');
    }
}
