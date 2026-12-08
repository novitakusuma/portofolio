<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class Lokasi extends Model
{
    public $timestamps = false;
    protected $fillable = ['kd_lokasi', 'nm_lokasi'];
}
