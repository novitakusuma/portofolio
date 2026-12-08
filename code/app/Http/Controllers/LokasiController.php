<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Auth;
use App\Model\Lokasi;
use Carbon\Carbon;
use Illuminate\Support\Facades\Redirect;
use PDF;
use Illuminate\Support\Facades\Response;
use DataTables;

class LokasiController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function data()
    {
        // data lokasi //
        $data = Lokasi::all();
        return DataTables::eloquent($data)
        ->addIndexColumn()
        ->addColumn('aksi', function ($data) {
            return '
            <div class="btn-group">
                <button onclick="editForm(`'. route('lokasi.update', $data->id) .'`)" class="btn btn-sm btn-info btn-flat"><i class="fa fa-pencil"></i></button>
                <button onclick="deleteData(`'. route('lokasi.destroy', $data->id) .'`)" class="btn btn-sm btn-danger btn-flat"><i class="fa fa-trash"></i></button>
            </div>
            ';
        })->make(true);
    }

    public function index()
    {
        // index lokasi //
        $datas = Lokasi::paginate();
        return view('lokasi.index', compact('datas'));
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
        // store lokasi //
        $store = Lokasi::create([
            'kd_lokasi' => strtoupper($request['kd_lokasi']),
            'nm_lokasi' => $request['nm_lokasi'],
        ]);
        if($store){
            log_action(Auth::user()->username, text_log());
            return Redirect::route('lokasi.index')->with(['message' => 'berhasil..! di tambah !','alert-type' => 'success']);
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
        $data = Lokasi::find($id);
        return response()->json($data);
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
        // store lokasi //
        $update = Lokasi::find($id)->update([
            'kd_lokasi' => strtoupper($request['kd_lokasi']),
            'nm_lokasi' => $request['nm_lokasi'],
        ]);
        if($update){
            log_action(Auth::user()->username, text_log());
            return Redirect::route('lokasi.index')->with(['message' => 'berhasil..! di tambah !','alert-type' => 'success']);
        }else{
            return Redirect::back()->with(['message' => 'gagal..! di tambah !','alert-type' => 'error']);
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
        // delete lokasi //
        $delete = Lokasi::find($id);
        $delete->delete();
        if($delete){
            log_action(Auth::user()->username, text_log());
            return Redirect::route('lokasi.index')->with(['message' => 'berhasil..! di tambah !','alert-type' => 'success']);
        }else{
            return Redirect::back()->with(['message' => 'gagal..! di tambah !','alert-type' => 'error']);
        }

    }
}
