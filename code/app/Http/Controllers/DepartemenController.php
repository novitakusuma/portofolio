<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Auth;
use App\Model\Departemen;
use Illuminate\Support\Facades\Redirect;

class DepartemenController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        $datas = Departemen::where('del_status', 0)->orderby('nama_departemen')->paginate(20);
        return view('departemen.index', compact('datas'));
    }

    public function create()
    {
        //
    }

    public function store(Request $request)
    {
        $insert = Departemen::create([
            'nama_departemen' => strtoupper($request['nama_departemen'])
        ]);
        if($insert){
            log_action(Auth::user()->username, text_log());
            return Redirect::route('departemen.index')->with(['message' => 'berhasil..! di tambah !','alert-type' => 'success']);
        }else{
            return Redirect::back()->with(['message' => 'gagal..! di tambah !','alert-type' => 'error']);
        }
    }

    public function show($id)
    {
        //
    }

    public function edit($id)
    {
        //
    }

    public function update(Request $request, $id)
    {
        $update = Departemen::find($id)->update([
            'nama_departemen' => strtoupper($request['nama_departemen'])
        ]);
        if($update){
            log_action(Auth::user()->username, text_log());
            return Redirect::back()->with(['message' => 'berhasil..! di ubah !','alert-type' => 'success']);
        }else{
            return Redirect::back()->with(['message' => 'gagal..! di ubah !','alert-type' => 'error']);
        }
    }

    public function destroy($id)
    {
        $delete = Departemen::find($id)->update([
            'del_status'  => true
        ]);
        if($delete){
            log_action(Auth::user()->username, text_log());
            return Redirect::back()->with(['message' => 'berhasil..! di hapus !','alert-type' => 'success']);
        }else{
            return Redirect::back()->with(['message' => 'gagal..! di hapus !','alert-type' => 'error']);
        }
    }

    public function cari_departemen(Request $request)
    {
        $cari = $request->get('q');
        $datas = Departemen::where('nama_departemen', 'like', '%'.$cari.'%')->where('del_status', 0)->paginate();
        log_action(Auth::user()->username, text_log());
        $datas->appends($request->only('q'));
        return view('departemen.index', compact('datas'));
    }
}