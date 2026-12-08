<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Auth;
use App\Model\Tb_stok;
use App\Model\Satuan;
use App\Model\Tb_permintaan;
use App\Model\List_permintaan;
use App\Model\Tb_pengambilan;
use App\Model\List_pengambilan;
use Carbon\Carbon;
use App\Model\Log_barang;
use Illuminate\Support\Facades\Redirect;

class AdminController extends Controller
{

    public function __construct()
    {
        $this->middleware('auth');
    }

    public function lap_stok()
    {
        $datas = Tb_stok::latest('created_at')->paginate(20);
        //dd($datas);
        return view('admin.barang', compact('datas'));
    }

    public function lap_permintaan()
    {
        $datas = Tb_permintaan::with('get_list')->where('status', '<', 4)->latest('created_at')->paginate(20);
        return view('admin.permintaan', compact('datas'));
    }

    public function lap_pengambilan()
    {
        $datas = Tb_pengambilan::with('get_list')->latest('created_at')->paginate(20);
        return view('admin.pengambilan', compact('datas'));
    }

    public function laporan_in_out()
    {
        $datas = Log_barang::latest('created_at')->paginate(20);
        // dd($datas);
        return view('admin.laporan_in_out', compact('datas'));
    }

    public function cari_history(Request $request)
    {
        // dd($request);
        $q = str_replace(" ", "", $request['q']);
        $ar_q = explode("-", $q);
        $start = Carbon::createFromFormat('d/m/Y', $ar_q[0])->startOfDay();
        $end = Carbon::createFromFormat('d/m/Y', $ar_q[1])->endOfDay();
        $datas = Log_barang::whereBetween('created_at',[$start,$end])->latest('created_at')->paginate(20);
        $datas->appends($request->only('q'));
        return view('admin.laporan_in_out', compact('datas'));
    }

    public function c_stok(Request $request)
    {
        $cari = $request->get('q');
        $by = $request->get('cari');
        if($by == 'nama'){
            $query =  Tb_stok::Where('nama_barang', 'like', '%'.$cari.'%');
        }else{
            $query =  Tb_stok::where('kd_barang', 'like', '%'.$cari.'%');
        }
        $datas = $query->paginate();
        $datas->appends($request->only('q'));
        return view('admin.barang', compact('datas'));
    }

}
