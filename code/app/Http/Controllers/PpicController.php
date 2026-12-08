<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Auth;
use App\Model\Ppic;
use App\Model\Lines;
use Illuminate\Support\Facades\Redirect;

class PpicController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        $datas = Ppic::paginate(10);
        $lines = Lines::with('division')->orderBy('created_at','desc')->get();
        return view('ppic.index', compact('datas','lines'));
    }

    public function store(Request $request)
    {
        $insert = Ppic::create([
            'nama' => strtoupper($request['nama']),
            'kode_line' => strtoupper($request['kode_line'])
        ]);
        if($insert){
            log_action(Auth::user()->username, text_log());
            return Redirect::route('ppic.index')->with(['message' => 'berhasil..! di tambah !','alert-type' => 'success']);
        }else{
            return Redirect::back()->with(['message' => 'gagal..! di tambah !','alert-type' => 'error']);
        }
    }

    public function update(Request $request, $id)
    {
        $update = Ppic::find($id)->update([
            'nama' => strtoupper($request['nama']),
            'kode_line' => strtoupper($request['kode_line'])
        ]);
        if($update){
            log_action(Auth::user()->username, text_log());
            return Redirect::back()->with(['message' => 'berhasil..! di ubah !','alert-type' => 'success']);
        }else{
            return Redirect::back()->with(['message' => 'gagal..! di ubah !','alert-type' => 'error']);
        }
    }
}
