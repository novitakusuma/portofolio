<?php
namespace App\Model;
use Illuminate\Database\Eloquent\Model;

class Klasifikasi3 extends Model
{
    protected $fillable = ['join_kla2', 'code', 'name'];

    public function get_klasifikasi2()
    {
        return $this->hasone(Klasifikasi2::class, 'id', 'join_kla2');
    }

    public function get_stok()
    {
        return $this->hasone(TbStokPabrik::class, 'id', 'id_kode_item');
    }
}