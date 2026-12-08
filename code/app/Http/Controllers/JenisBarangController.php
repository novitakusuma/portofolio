<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Auth;
use App\Model\Jenis_barang;
use Illuminate\Support\Facades\Redirect;

class JenisBarangController extends Controller
{
    /** 
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */

    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        $datas = Jenis_barang::where('del_status', 0)->orderby('nama_jenis')->paginate(20);
        return view('jenis_barang.index', compact('datas'));
    }
 
    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $insert = Jenis_barang::create([
            'nama_jenis' => strtoupper($request['nama_jenis']),
            'keterangan' => strtoupper($request['keterangan'])
        ]);
        if($insert){
            log_action(Auth::user()->username, text_log());
            return Redirect::route('jenis_barang.index')->with(['message' => 'berhasil..! di tambah !','alert-type' => 'success']);
        }else{
            return Redirect::back()->with(['message' => 'gagal..! di tambah !','alert-type' => 'error']);
        }
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        $update = Jenis_barang::find($id)->update([
            'nama_jenis' => strtoupper($request['nama_jenis']),
            'keterangan' => strtoupper($request['keterangan'])
        ]);
        if($update){
            log_action(Auth::user()->username, text_log());
            return Redirect::back()->with(['message' => 'berhasil..! di ubah !','alert-type' => 'success']);
        }else{
            return Redirect::back()->with(['message' => 'gagal..! di ubah !','alert-type' => 'error']);
        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $delete = Jenis_barang::find($id)->update([
            'del_status'  => true
        ]);
        if($delete){
            log_action(Auth::user()->username, text_log());
            return Redirect::back()->with(['message' => 'berhasil..! di hapus !','alert-type' => 'success']);
        }else{
            return Redirect::back()->with(['message' => 'gagal..! di hapus !','alert-type' => 'error']);
        }
    }

    public function cari_jenis(Request $request)
    {
        $cari = $request->get('q');
        $datas = Jenis_barang::where('nama_jenis', 'like', '%'.$cari.'%')->where('del_status', 0)->paginate();
        log_action(Auth::user()->username, text_log());
        $datas->appends($request->only('q'));
        return view('jenis_barang.index', compact('datas'));
    }
}
