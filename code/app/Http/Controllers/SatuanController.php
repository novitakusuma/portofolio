<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Auth;
use App\Model\Satuan;
use Illuminate\Support\Facades\Redirect;

class SatuanController extends Controller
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
        $datas = Satuan::paginate(20);
        return view('satuan.index', compact('datas'));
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
        $insert = Satuan::create([
            'nama_satuan' => $request['nama_satuan'],
            'simbol_satuan' => $request['simbol_satuan']
        ]);
        if($insert){
            log_action(Auth::user()->username, text_log());
            return Redirect::route('satuan.index')->with(['message' => 'berhasil..! di tambah !','alert-type' => 'success']);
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
        $update = Satuan::find($id)->update([
            'nama_satuan' => $request['nama_satuan'],
            'simbol_satuan' => $request['simbol_satuan']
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
        $delete = Satuan::find($id)->delete();
        if($delete){
            log_action(Auth::user()->username, text_log());
            return Redirect::back()->with(['message' => 'berhasil..! di hapus !','alert-type' => 'success']);
        }else{
            return Redirect::back()->with(['message' => 'gagal..! di hapus !','alert-type' => 'error']);
        }
    }

    public function cari_satuan(Request $request)
    {
        $cari = $request->get('q');
        $datas = Satuan::where('nama_satuan', 'like', '%'.$cari.'%')->paginate();
        log_action(Auth::user()->username, text_log());
        $datas->appends($request->only('q'));
        return view('satuan.index', compact('datas'));
    }
}
