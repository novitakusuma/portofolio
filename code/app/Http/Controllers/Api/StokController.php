<?php

namespace App\Http\Controllers\Api;

use App\Model\Tb_stok;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class StokController extends Controller
{
    public function index(){
        $datas = Tb_stok::with('get_sat')->get();
        return response($datas->toJson(JSON_PRETTY_PRINT),201);
    }
}
