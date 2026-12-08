<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class Tb_permintaan extends Model
{
    protected $fillable = ['no_permintaan', 'tgl_permintaan', 'level_urgensi', 'dibuat_oleh', 'diminta_oleh', 'departemen', 'lok_area', 'urgensi', 'status', 'keterangan', 'progres_po', 'file_upload', 'jenis_kat'];

    public function get_list()
    {
        return $this->hasmany(List_permintaan::class, 'id_join', 'id');
    }
}
