<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class Log_history extends Model
{
    protected $fillable = ['created_by', 'action'];
}
