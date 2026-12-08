<?php

namespace App\Http\Controllers\Api;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class DataKaryawanController extends Controller
{
    public function index() {
        return response()->json(Product::all(), 200);
    }
}
