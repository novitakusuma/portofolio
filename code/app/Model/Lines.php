<?php

namespace App\Model;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Lines extends Model
{
    // use SoftDeletes;
    
    protected $table = "lines";
    protected $primaryKey = "id";
    protected $guarded = [];
    // protected $dates = ['deleted_at'];

    public function division()
    {
        return $this->belongsTo(Divisions::class);
    } 
}