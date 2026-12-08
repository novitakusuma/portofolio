<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class Divisions extends Model
{
    protected $table = "divisions";
    protected $primaryKey = "id";
    protected $guarded = [];

    public function lines()
    {
        return $this->hasMany(Line::class);
    }
}
