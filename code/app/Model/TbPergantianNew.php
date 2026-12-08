<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class TbPergantianNew extends Model
{
    protected $fillable = ['no_pergantian', 'tgl_pergantian', 'keterangan', 'dibuat_oleh', 'status', 'lok_area'];

    public function get_list()
    {
        return $this->hasmany(TbListPergantianNew::class, 'join_id', 'id');
    }
} 
