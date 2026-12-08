<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Auth;
use App\Model\Sku;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\DB;

class SkuController extends Controller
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
        $datas = Sku::with('get_line')->with('get_line.division')->with('get_brg')->paginate(20);
        // dd($datas);
        return view('sku.index', compact('datas'));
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
       
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $sku = Sku::findorfail($id);
        $data = DB::table('skus')
            ->select('skus.kode_sku','skus.tanggal_pengambilan','tb_stoks.nama_lain','tb_stoks.kode_item','skus.created_at')
            ->join('tb_stoks', 'skus.id_barang', '=', 'tb_stoks.id')
            ->where('skus.kode_sku','like', $sku->kode_sku)
            ->orderBy('skus.created_at','DESC');
        $datas = $data->paginate();
        // dd($datas);
        return view('sku.history', compact('datas'));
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
        
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        
    }

    // public function cari_satuan(Request $request)
    // {
    //     $cari = $request->get('q');
    //     $datas = Satuan::where('nama_satuan', 'like', '%'.$cari.'%')->paginate();
    //     log_action(Auth::user()->username, text_log());
    //     $datas->appends($request->only('q'));
    //     return view('satuan.index', compact('datas'));
    // }
}
