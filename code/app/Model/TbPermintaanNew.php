<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class TbPermintaanNew extends Model
{
    protected $table = "tb_permintaan_news";
    protected $fillable = ['no_permintaan', 'tgl_permintaan', 'dibuat_oleh', 'lok_area', 'urgensi', 'status', 'keterangan', 'progres_po', 'file_upload', 'jenis_kat', 'batas_waktu', 'approved'];

    public function get_list()
    {
        return $this->hasmany(TbListPermintaanNew::class, 'id_join', 'id');
    }

    public function get_ppic()
    {
        return $this->hasone(Ppic::class ,'id', 'ppic');
    }

    public function get_kode_line()
    {
        return $this->hasone(Lines::class ,'id', 'kode_line');
    }
}
