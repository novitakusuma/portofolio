<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Auth;
use App\Model\TbSatuanNew;
use Illuminate\Support\Facades\Redirect;

class TbSatuanNewController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }
    
    public function index()
    {
        $datas = TbSatuanNew::orderby('id', 'desc')->paginate(10);
        return view('satuan.new_satuan', compact('datas'));
    }

    public function store(Request $request)
    {
        $insert = TbSatuanNew::create([
            'nama_satuan' => strtoupper($request['nama_satuan']),
            'simbol_satuan' => strtoupper($request['simbol_satuan'])
        ]);
        if($insert){
            log_action(Auth::user()->username, text_log());
            return Redirect::route('satuan_barang.index')->with(['message' => 'berhasil..! di tambah !','alert-type' => 'success']);
        }else{
            return Redirect::back()->with(['message' => 'gagal..! di tambah !','alert-type' => 'error']);
        }
    }

    public function update(Request $request, $id)
    {
        $update = TbSatuanNew::find($id)->update([
            'nama_satuan' => strtoupper($request['nama_satuan']),
            'simbol_satuan' => strtoupper($request['simbol_satuan'])
        ]);
        if($update){
            log_action(Auth::user()->username, text_log());
            return Redirect::route('satuan_barang.index')->with(['message' => 'berhasil..! di ubah !','alert-type' => 'success']);
        }else{
            return Redirect::back()->with(['message' => 'gagal..! di ubah !','alert-type' => 'error']);
        }
    }

    public function destroy($id)
    {
        $delete = TbSatuanNew::find($id)->delete();
        if($delete){
            log_action(Auth::user()->username, text_log());
            return Redirect::route('satuan_barang.index')->with(['message' => 'berhasil..! di hapus !','alert-type' => 'success']);
        }else{
            return Redirect::back()->with(['message' => 'gagal..! di hapus !','alert-type' => 'error']);
        }
    }

    public function cari_satuan_barang(Request $request)
    {
        $cari = $request->get('q');
        $by = $request->get('cari');
        if($by == 'nama_satuan'){
            $query =  TbSatuanNew::Where('nama_satuan', 'like', '%'.$cari.'%');
        }else{
            $query =  TbSatuanNew::where('simbol_satuan', 'like', '%'.$cari.'%');
        }
        log_action(Auth::user()->username, text_log());
        $datas = $query->paginate();
        $datas->appends($request->only('cari', 'q'));
        return view('satuan.new_satuan', compact('datas'));
    }
}
