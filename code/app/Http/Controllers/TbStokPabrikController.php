<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Auth;
use App\Model\TbStokPabrik;
use App\Model\TbSatuanNew;
use App\Model\ItemPeriods;
use App\Model\Klasifikasi1;
use App\Model\Klasifikasi2;
use App\Model\Klasifikasi3;
use App\Model\Lines;
use App\Model\Log_barang_new;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Redirect;

class TbStokPabrikController extends Controller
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
        $datas = TbStokPabrik::from('tb_stok_pabriks')
            ->join('klasifikasi3s', 'klasifikasi3s.id', '=', 'tb_stok_pabriks.id_kla_3')
            ->join('klasifikasi2s', 'klasifikasi2s.id', '=', 'klasifikasi3s.join_kla2')
            ->join('klasifikasi1s', 'klasifikasi1s.id', '=', 'klasifikasi2s.join_kla1')
            ->where('kd_area', Auth::user()->akses)
            ->where('del_stat', 0)
            ->select(
                'tb_stok_pabriks.*',
                'klasifikasi3s.name',
                DB::raw("CONCAT(klasifikasi1s.code, klasifikasi2s.code, klasifikasi3s.code) as kode_item_sku")
            )
            ->orderBy('updated_at', 'desc')
            ->paginate(10);

        $items = Klasifikasi3::from('klasifikasi3s')
            ->join('klasifikasi2s', 'klasifikasi2s.id', '=', 'klasifikasi3s.join_kla2')
            ->join('klasifikasi1s', 'klasifikasi1s.id', '=', 'klasifikasi2s.join_kla1')
            ->select(
                'klasifikasi3s.id as id',
                'klasifikasi3s.name as nama_item',
                DB::raw("CONCAT(klasifikasi1s.code, klasifikasi2s.code, klasifikasi3s.code) as kode_item_sku")
            )
            ->orderBy('kode_item_sku', 'asc')
            ->get();
        $masa_pakai = ItemPeriods::all();
        $satuan = TbSatuanNew::all();
        $klasifikasi_satu = Klasifikasi1::all();
        $klasifikasi_dua = Klasifikasi2::all();
        return view('stok_new.index', compact('datas', 'satuan','masa_pakai','items','klasifikasi_satu','klasifikasi_dua'));
    } 

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $items = Klasifikasi3::from('klasifikasi3s')
            ->join('klasifikasi2s', 'klasifikasi2s.id', '=', 'klasifikasi3s.join_kla2')
            ->join('klasifikasi1s', 'klasifikasi1s.id', '=', 'klasifikasi2s.join_kla1')
            ->select(
                'klasifikasi3s.id as id',
                'klasifikasi3s.name as nama_item',
                DB::raw("CONCAT(klasifikasi1s.code, klasifikasi2s.code, klasifikasi3s.code) as kode_item_sku")
            )
            ->orderBy('kode_item_sku', 'asc')
            ->get();
        $masa_pakai = ItemPeriods::all();
        $satuan = TbSatuanNew::all();
        $klasifikasi_satu = Klasifikasi1::all();
        $klasifikasi_dua = Klasifikasi2::all();
        $kode_line = Lines::all();
        return view('stok_new.create', compact('satuan','masa_pakai','items','klasifikasi_satu','klasifikasi_dua','kode_line'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $klasifikasi3 = Klasifikasi3::where('join_kla2', $request->klasifikasi_dua_id)->max('code');
        if (!$klasifikasi3) {
            $code = '001';
        } else {
            $code = str_pad(((int)$klasifikasi3) + 1, 3, '0', STR_PAD_LEFT);
        }
        $klasifikasi = new Klasifikasi3();
        $klasifikasi->code = $code;
        $klasifikasi->name = strtoupper($request->nama_item);
        $klasifikasi->join_kla2 = $request->klasifikasi_dua_id;
        $klasifikasi->save();

        $insert = TbStokPabrik::create([
            'id_kla_3' => $klasifikasi->id,
            'jenis_barang' => strtoupper($request['jenis_barang']),
            'qty_barang' => strtoupper($request['qty_barang']),
            'qty_minimum' => strtoupper($request['qty_minimum']),
            'satuan' => strtoupper($request['satuan']),
            'masa_pakai' => strtoupper($request['masa_pakai']),
            'kd_area' => Auth::user()->akses,
            'del_stat' => false
        ]);
        if($insert){
            foreach($kode_item as $i => $list){
                TbListPengambilanNew::create([
                    'join_id'           => $insert->id,
                    'id_barang'         => $list,
                    'kategori'          => $request['kategori_barang'][$i],
                    'qty_pengambilan'    => $request['qty'][$i]
                ]);
                // log_action(Auth::user()->username, text_log());
            }
            // log_action(Auth::user()->username, text_log());
            return Redirect::route('stok.index')->with(['message' => 'berhasil..! di tambah !','alert-type' => 'success']);
        }else{
            return Redirect::back()->with(['message' => 'gagal..! di tambah !','alert-type' => 'error']);
        }
    }

    public function show($id)
    {
        $datas = Log_barang_new::from('log_barang_news')
            ->join('tb_stok_pabriks', 'tb_stok_pabriks.id', '=', 'log_barang_news.id_barang')
            ->join('klasifikasi3s', 'klasifikasi3s.id', '=', 'tb_stok_pabriks.id_kla_3')
            ->join('klasifikasi2s', 'klasifikasi2s.id', '=', 'klasifikasi3s.join_kla2')
            ->join('klasifikasi1s', 'klasifikasi1s.id', '=', 'klasifikasi2s.join_kla1')
            ->where('log_barang_news.id_barang','=',$id)
            ->select(
                'log_barang_news.*',
                'klasifikasi3s.name',
                DB::raw("CONCAT(klasifikasi1s.code, klasifikasi2s.code, klasifikasi3s.code) as kode_item_sku")
            )
            ->orderBy('kode_item_sku', 'asc')
            ->paginate(10);
        return view('stok_new.history_item', compact('datas'));
    }

    public function update(Request $request, $id)
    {
        $update = TbStokPabrik::find($id)->update([
            'jenis_barang' => strtoupper($request['jenis_barang']),
            'qty_barang' => strtoupper($request['qty_barang']),
            'qty_minimum' => strtoupper($request['qty_minimum']),
            'satuan' => strtoupper($request['satuan']),
            'masa_pakai' => strtoupper($request['masa_pakai'])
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
        $delete = TbStokPabrik::find($id)->update([
            'del_stat'  => true
        ]);
        if($delete){
            log_action(Auth::user()->username, text_log());
            return Redirect::back()->with(['message' => 'berhasil..! di hapus !','alert-type' => 'success']);
        }else{
            return Redirect::back()->with(['message' => 'gagal..! di hapus !','alert-type' => 'error']);
        }
    }

    public function cari_stok_pabrik(Request $request)
    {
        $cari = $request->get('q');
        $by = $request->get('cari');
        $sort = $request->get('sortby');
        if($by == 'nama'){
            $query = TbStokPabrik::from('tb_stok_pabriks')
            ->join('klasifikasi3s', 'klasifikasi3s.id', '=', 'tb_stok_pabriks.id_kla_3')
            ->join('klasifikasi2s', 'klasifikasi2s.id', '=', 'klasifikasi3s.join_kla2')
            ->join('klasifikasi1s', 'klasifikasi1s.id', '=', 'klasifikasi2s.join_kla1')
            ->where('kd_area', Auth::user()->akses)
            ->where('del_stat', 0)
            ->where('klasifikasi3s.name', 'like', '%'.$cari.'%')
            ->select(
                'tb_stok_pabriks.*',
                'klasifikasi3s.name',
                DB::raw("CONCAT(klasifikasi1s.code, klasifikasi2s.code, klasifikasi3s.code) as kode_item_sku")
            )
            ->orderBy('kode_item_sku', 'asc');
        }else{
            $query = TbStokPabrik::from('tb_stok_pabriks')
            ->join('klasifikasi3s', 'klasifikasi3s.id', '=', 'tb_stok_pabriks.id_kla_3')
            ->join('klasifikasi2s', 'klasifikasi2s.id', '=', 'klasifikasi3s.join_kla2')
            ->join('klasifikasi1s', 'klasifikasi1s.id', '=', 'klasifikasi2s.join_kla1')
            ->where('kd_area', Auth::user()->akses)
            ->where('del_stat', 0)
            ->where(DB::raw("CONCAT(klasifikasi1s.code, klasifikasi2s.code, klasifikasi3s.code)"), 'like', '%'.$cari.'%')
            ->select(
                'tb_stok_pabriks.*',
                'klasifikasi3s.name',
                DB::raw("CONCAT(klasifikasi1s.code, klasifikasi2s.code, klasifikasi3s.code) as kode_item_sku")
            )
            ->orderBy('kode_item_sku', 'asc');
        }

        if(!empty($sort)){
            if($sort == 'stok_terendah'){
                $datas = $query->where('tb_stok_pabriks.qty_barang','=<', 0)->orderBy('tb_stok_pabriks.qty_barang', 'asc')->paginate();
            }elseif($sort == 'stok_terbanyak'){
                $datas = $query->where('tb_stok_pabriks.qty_barang','>=', 0)->orderBy('tb_stok_pabriks.qty_barang', 'desc')->paginate();
            }elseif($sort == 'stok_minimum'){
                $datas = $query->where('tb_stok_pabriks.qty_minimum', 0)->orderBy('tb_stok_pabriks.qty_minimum', 'asc')->paginate();
            }
        }
        $items = Klasifikasi3::from('klasifikasi3s')
            ->join('klasifikasi2s', 'klasifikasi2s.id', '=', 'klasifikasi3s.join_kla2')
            ->join('klasifikasi1s', 'klasifikasi1s.id', '=', 'klasifikasi2s.join_kla1')
            ->select(
                'klasifikasi3s.id as id',
                'klasifikasi3s.name as nama_item',
                DB::raw("CONCAT(klasifikasi1s.code, klasifikasi2s.code, klasifikasi3s.code) as kode_item_sku")
            )
            ->orderBy('kode_item_sku', 'asc')
            ->get();

        log_action(Auth::user()->username, text_log());
        $datas = $query->paginate();
        $datas->appends($request->only('cari', 'q', 'sortby'));
        $satuan = TbSatuanNew::all();
        $masa_pakai = ItemPeriods::all();
        return view('stok_new.index', compact('datas', 'satuan','items','masa_pakai'));
    }

    public function get_data_barang($id)
    {
        $data = Tb_stok::with('get_sat')->find($id);
        return $data;
    }

    public function data_barang_pabrik()
    { 
        $datas = Tb_stok::where('del_stat', '=', 0)->where('kd_area', '=', "P")->latest('created_at')->paginate(20);
        $satuan = Satuan::all();
        return view('stok.data_barang_pabrik', compact('datas','satuan'));
    }
}
