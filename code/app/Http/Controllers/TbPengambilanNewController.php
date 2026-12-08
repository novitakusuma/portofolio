<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Auth;
use App\Model\TbPengambilanNew;
use App\Model\TbListPengambilanNew;
use App\Model\TbStokPabrik;
use App\Model\TbSatuanNew;
use App\Model\Klasifikasi1;
use App\Model\Klasifikasi2;
use App\Model\Klasifikasi3;
use App\Model\Lines;
use App\Model\Ppic;
use App\Model\Sku;
use App\Model\Log_barang_new;
use Carbon\Carbon;
use Illuminate\Support\Facades\Redirect;
use PDF;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Response;
use DataTables;

class TbPengambilanNewController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        $datas = TbPengambilanNew::with('get_list')->with('get_kode_line')->with('get_ppic')->where('status', '<', 4)->where('lok_area', Auth::user()->akses)->latest('created_at')->paginate(20);
        $brg = TbStokPabrik::with('get_sat')->where('del_stat', 0)->where('kd_area', Auth::user()->akses)->get();
        return view('pengambilan_new.index', compact('datas', 'brg'));
    }

    public function create()
    {
        $brg = TbStokPabrik::from('tb_stok_pabriks')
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
            ->orderBy('kode_item_sku', 'asc')
            ->get();
        $kode_line = Lines::all();
        $ppic = Ppic::with('get_kode_line')->get(); 
        $satuan = TbSatuanNew::all();
        return view('pengambilan_new.create', compact('brg','kode_line','satuan','ppic')); 
    }

    public function store(Request $request)
    {
        $kode_item = $request['kode_item'];
        $insert = TbPengambilanNew::create([
            'no_pengambilan' => $this->auto_num(),
            'tgl_pengambilan' => $request['tgl_pengambilan'],
            'dibuat_oleh' => strtoupper($request['dibuat_oleh']),
            'ppic' => strtoupper($request['ppic']),
            'kode_line' => strtoupper($request['kode_line']),
            'lok_area' => Auth::user()->akses,
            'status' => 0,
            'keterangan' => strtoupper($request['keterangan'])
        ]);
        // log_action(Auth::user()->username, text_log());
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
            return Redirect::route('pengambilan_new.index')->with(['message' => 'berhasil..! di buat !','alert-type' => 'success']);
        }else{
           return Redirect::back()->with(['message' => 'gagal..! di buat !','alert-type' => 'error']);
        }
    }

    public function show($id)
    {
        $data = TbPengambilanNew::with('get_list')->findorfail($id);
        return view('pengambilan_new.show', compact('data'));
    }

    public function edit($id)
    {
        $brg = TbStokPabrik::from('tb_stok_pabriks')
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
            ->orderBy('kode_item_sku', 'asc')
            ->get();
        $kode_line = Lines::all();
        $ppic = Ppic::all();
        $satuan = TbSatuanNew::all();
        $data = TbPengambilanNew::with('get_list')->with('get_list.get_brg')->with('get_list.get_brg')->with('get_list.get_brg.get_nama_barang')->with('get_list.get_brg.get_nama_barang.get_klasifikasi2')->with('get_list.get_brg.get_nama_barang.get_klasifikasi2.get_klasifikasi1')->findorfail($id);
        return view('pengambilan_new.edit', compact('data', 'brg','kode_line','ppic'));
    }

    public function update_list(Request $request, $id)
    {
        $update = TbListPengambilanNew::find($id);
        $update = $update->update([
            'id_barang'         => $request['nama_barang'],
            'kategori'          => $request['kategori_barang'],
            'qty_pengambilan'    => $request['qty_pengambilan']
        ]);
        if($update){
            // log_action(Auth::user()->username, text_log());
            return Redirect::back()->with(['message' => 'berhasil..! diubah !','alert-type' => 'success']);
        }else{
           return Redirect::back()->with(['message' => 'gagal..! diubah !','alert-type' => 'error']);
        }
    }

    public function add_list(Request $request)
    {
        $add = TbListPengambilanNew::create([
            'join_id'           => $request['id_join'],
            'id_barang'         => $request['kode_item'],
            'kategori'          => $request['kategori_barang'],
            'qty_pengambilan'    => $request['qty']
        ]);
        if($add){
            // log_action(Auth::user()->username, text_log());
            return Redirect::back()->with(['message' => 'berhasil..! ditambah !','alert-type' => 'success']);
        }else{
           return Redirect::back()->with(['message' => 'gagal..! ditambah !','alert-type' => 'error']);
        }
    }

    public function update(Request $request, $id)
    {
        $update = TbPengambilanNew::find($id)->update([
            'tgl_pengambilan' => $request['tgl_pengambilan'],
            'dibuat_oleh' => strtoupper($request['dibuat_oleh']),
            'ppic' => strtoupper($request['ppic']),
            'kode_line' => strtoupper($request['kode_line']),
            'lok_area' => Auth::user()->akses,
            'status' => 0,
            'keterangan' => strtoupper($request['keterangan'])
        ]);
        if($update){
            // log_action(Auth::user()->username, text_log());
            return Redirect::route('pengambilan_new.edit', $id)->with(['message' => 'berhasil..! diubah !','alert-type' => 'success']);
        }else{
           return Redirect::back()->with(['message' => 'gagal..! diubah !','alert-type' => 'error']);
        }
    }

    // public function destroy($id)
    // {
    //     $delete = Tb_pengambilan::findorfail($id)->update([
    //         'status' => 4
    //     ]);
    //     if($delete){
    //         return Redirect::back()->with(['message' => 'berhasil..! dihapus !','alert-type' => 'success']);
    //     }else{
    //         return Redirect::back()->with(['message' => 'gagal..! dihapus !','alert-type' => 'error']);
    //     }
    // }

    private function auto_num()
    {
        $q = TbPengambilanNew::where('tgl_pengambilan', 'like', '%'.date('Y').'%')->where('lok_area', Auth::user()->akses)->latest('created_at')->first();
        if ($q){
            $kode = floatval(substr($q['no_pengambilan'],0,3)) + 1;
            $kode = str_pad($kode, 3, '0', STR_PAD_LEFT)."/".$this->autotgl();
            return $kode;
        }else{
            return "001/".$this->autotgl();
        }
    }

    private function autotgl()
    {
    $bln = date('n');
    $tahun = date ('Y');
    switch ($bln){
        case 1: 
            return "PEN-".Auth::user()->akses."/I/".$tahun;
            break;
        case 2:
            return "PEN-".Auth::user()->akses."/II/".$tahun;
            break;
        case 3:
            return "PEN-".Auth::user()->akses."/III/".$tahun;
            break;
        case 4:
            return "PEN-".Auth::user()->akses."/IV/".$tahun;
            break;
        case 5:
            return "PEN-".Auth::user()->akses."/V/".$tahun;
            break;
        case 6:
            return "PEN-".Auth::user()->akses."/VI/".$tahun;
            break;
        case 7:
            return "PEN-".Auth::user()->akses."/VII/".$tahun;
            break;
        case 8:
            return "PEN-".Auth::user()->akses."/VIII/".$tahun;
            break;
        case 9:
            return "PEN-".Auth::user()->akses."/IX/".$tahun;
            break;
        case 10:
            return "PEN-".Auth::user()->akses."/X/".$tahun;
            break;
        case 11:
            return "PEN-".Auth::user()->akses."/XI/".$tahun;
            break;
        case 12:
            return "PEN-".Auth::user()->akses."/XII/".$tahun;
            break;
        }
    }

    public function v_pengambilan_new($id)
    {
        $data = TbPengambilanNew::with('get_list')->findorfail($id);
        return view('cetak.pengambilan_new', compact('data'));
    }

    public function cetak_new($id)
    {
        $data = TbPengambilanNew::with('get_list')->with('get_kode_line')->with('get_list.get_brg')->findorfail($id);
        $cek_log = $this->cek_outbound_new($data->no_pengambilan);
        $pdf = PDF::loadView('cetak.pengambilan_new', compact('data'));
        if($pdf){
            if(!$cek_log){
                foreach($data->get_list as $loop){
                    $this->update_outbound_new($loop['id_barang'], $loop['qty_pengambilan']);
                    action_in_out_new($loop['id_barang'], $data['no_pengambilan'], $loop['qty_pengambilan'], 'OUT');

                    if($loop->kategori == 1){
                        for($i = 1; $i <= $loop['qty_pengambilan']; $i++){
                            $line = Lines::find($data->kode_line);
                            $lastItem = Sku::where('id_barang', $loop['id_barang'])
                                        ->orderBy('no_urut','desc')
                                        ->first();
                            $nextUrut = $lastItem ? str_pad((int)$lastItem->no_urut + 1, 3, '0', STR_PAD_LEFT) : '001';
                            $kode_sku = $data->get_kode_line->code."-".$loop->get_brg->get_nama_barang->get_klasifikasi2->get_klasifikasi1->code.$loop->get_brg->get_nama_barang->get_klasifikasi2->code.$loop->get_brg->get_nama_barang->code."-".$nextUrut;
                            $insert = Sku::create([
                                'id_line' => $data->kode_line,
                                'no_ref' => $data->no_pengambilan,
                                'id_barang' => $loop['id_barang'],
                                'no_urut' => $nextUrut,
                                'kode_sku' => $kode_sku,
                                'tanggal_pengambilan' => Carbon::now(),
                                'created_by' => Auth::user()->name
                            ]);
                        }
                    }
                }
            }
            TbPengambilanNew::find($id)->update([
                'status'    => 1
            ]);
        }
        return $pdf->stream();
    }

    public function update_outbound_new($id_brg, $jum_item)
    {
        $update = TbStokPabrik::find($id_brg);
        $jum_stok = $update->qty_barang;
        $jum_inbound = $jum_stok - $jum_item;
        $update->update([ 'qty_barang' => $jum_inbound ]);
    }

    public function del_list_peng_new($id)
    {
        $delete = TbListPengambilanNew::find($id)->delete();
        if($delete){
            // log_action(Auth::user()->username, text_log());
            return Redirect::back()->with(['message' => 'berhasil..! dihapus !','alert-type' => 'success']);
        }else{
            return Redirect::back()->with(['message' => 'gagal..! dihapus !','alert-type' => 'error']);
        }
    }

    // public function item_list_edit($id)
    // {
    //     $data = Tb_pengambilan::find($id);
    //     $datas = List_pengambilan::with('get_brg')->where('id_join', $data->id)->get();
    //     return Datatables::of($datas)->addColumn('action', function ($datas) {
    //         return '<a href="#" class="btn btn-xs btn-danger delete" id="'.$datas->id.'"><i class="glyphicon glyphicon-remove"></i> Delete</a>';
    //     })->make(true);
    // }

    
 
    // public function nm_item($param)
    // {
    //     $query = Tb_stok::find($param);
    //     if($query){
    //         return $query->nama_barang;
    //     }else{
    //         return null;
    //     }
    // }

    // public function sat_item($param)
    // {
    //     $query = Satuan::find($param);
    //     if($query){
    //         return $query->nama_satuan;
    //     }else{
    //         return null;
    //     }
    // }

    // public function data_pengambilan($param)
    // {
    //     $data = List_pengambilan::findorfail($param);
    //     return $data;
    // }
    
    // public function cari_pengambilan(Request $request)
    // {
    //     $text = $request['q'];
    //     $datas = Tb_pengambilan::with('get_list')->where('no_pengambilan', 'like', '%'.$text.'%')->latest('created_at')->paginate(20);
    //     if($datas->count() == 0)
    //     {
    //         $datas = Tb_pengambilan::whereHas('get_list', function ($query) use($text)
    //         {
    //              $query->where('nama_item', 'like', '%'.$text.'%');
    //         })->latest('created_at')->paginate(20);
    //     }
    //     $datas->appends($request->only('q'));
    //     log_action(Auth::user()->username, text_log());
    //     $brg = Tb_stok::with('get_sat')->get();
    //     return view('pengambilan.index', compact('datas', 'brg'));
    // }

    public function cek_outbound_new($param)
    {
        $query = Log_barang_new::where('no_ref', $param)->first();
        if($query){
            return true;
        }else{
            return false;
        }
    }  
}
