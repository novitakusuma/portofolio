<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class TbSatuanNew extends Model
{
    public $timestamps = false;
    protected $fillable = ['simbol_satuan', 'nama_satuan'];
}
