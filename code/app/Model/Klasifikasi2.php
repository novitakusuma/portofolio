<?php
namespace App\Model;
use Illuminate\Database\Eloquent\Model;

class Klasifikasi2 extends Model
{
    protected $fillable = ['join_kla1', 'code', 'name'];

    public function get_klasifikasi1()
    {
        return $this->hasone(Klasifikasi1::class, 'id', 'join_kla1');
    }

    public function get_klasifikasi3()
    {
        return $this->hasmany(Klasifikasi3::class, 'id', 'join_kla2');
    }
}