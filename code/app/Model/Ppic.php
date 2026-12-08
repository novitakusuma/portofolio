<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class Ppic extends Model
{
    protected $fillable = ['nama', 'kode_line'];

    public function get_kode_line()
    {
        return $this->hasone(Lines::class, 'id', 'kode_line');
    }
}
