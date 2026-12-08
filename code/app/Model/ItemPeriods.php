<?php

namespace App\Model;

use App\User;
use Illuminate\Database\Eloquent\Model;

class ItemPeriods extends Model
{
    protected $table = "item_periods";
    protected $primaryKey = "id";
    protected $guarded = [];
}
