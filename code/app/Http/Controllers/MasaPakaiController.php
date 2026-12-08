<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Auth;
use App\Model\ItemPeriods;
use Illuminate\Support\Facades\Redirect;

class MasaPakaiController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }
    
    public function index()
    {
        $datas = ItemPeriods::orderby('id', 'desc')->paginate(10);
        return view('masa_pakai.index', compact('datas'));
    }

    public function store(Request $request)
    {
        $insert = ItemPeriods::create([
            'duration' => strtoupper($request['duration']),
            'notes' => strtoupper($request['notes'])
        ]);
        if($insert){
            log_action(Auth::user()->username, text_log());
            return Redirect::route('masa_pakai.index')->with(['message' => 'berhasil..! di tambah !','alert-type' => 'success']);
        }else{
            return Redirect::back()->with(['message' => 'gagal..! di tambah !','alert-type' => 'error']);
        }
    }
}
