<?php
namespace App\Model;
use Illuminate\Database\Eloquent\Model;

class Klasifikasi1 extends Model
{
    protected $fillable = ['code', 'name'];

    public function get_klasifikasi2()
    {
        return $this->hasmany(Klasifikasi2::class, 'id', 'join_kla1');
    }
}