<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Auth;
use Illuminate\Support\Facades\Redirect;
// use GuzzleHttp\Client;

class SerahTerimaController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }
    
    public function index()
    {
        // $response = Http::get('https://app.fagetti.com/api/getAllKaryawan');

        // if ($response->successful()) {
        //     $dataKaryawan = $response->object(); 
        // } else {
        //     $dataKaryawan = []; 
        // }

        // return view('inventory.karyawan_list', compact('dataKaryawan'));
    }

    public function create()
    {
        $url = 'https://app.fagetti.com/api/getAllKaryawan';
    
        try {
            $json = file_get_contents($url);
            $dataKaryawan = json_decode($json);
        } catch (\Exception $e) {
            $dataKaryawan = [];
        }

        return view('asset.serah_terima.create_penyerahan', compact('dataKaryawan'));
    }
}
