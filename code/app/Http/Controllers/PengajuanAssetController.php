<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Auth;
use Illuminate\Support\Facades\Redirect;

class PengajuanAssetController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }
    
    public function index()
    {
        return view('asset.pengajuan_barang.index');
    }

    public function create()
    {
        return view('asset.pengajuan_barang.create'); 
    }
}
