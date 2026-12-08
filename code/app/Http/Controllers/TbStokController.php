<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Auth;
use App\Model\TbSatuanNew;
use App\Model\ItemPeriods;
use App\Model\Klasifikasi1;
use App\Model\Klasifikasi2;
use App\Model\Klasifikasi3;
use App\Model\Lines;
use App\Model\Ppic;
use App\Model\TbPemakaian;
use App\Model\Log_barang;
use App\Model\Tb_stok;
use App\Model\Satuan;
use App\Model\TbDetailStok;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Redirect;
use Milon\Barcode\DNS1D;

class TbStokController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        $datas = Tb_stok::where('kd_area', Auth::user()->akses)->where('del_stat', 0)->latest('created_at')->paginate(20);
        $satuan = TbSatuanNew::all();
        return view('stok.index', compact('datas', 'satuan'));
    }

    public function create()
    {
        $satuan = TbSatuanNew::all();
        $klasifikasi_satu = Klasifikasi1::all();
        $klasifikasi_dua = Klasifikasi2::all();
        $kode_line = Lines::with('division')->get();
        return view('stok.create', compact('satuan','klasifikasi_satu','klasifikasi_dua','kode_line'));
    }

    public function store(Request $request)
    {
        $kode_line = $request['kode_line'];

        if(Auth::user()->akses == "P"){
            $klasifikasi3 = Klasifikasi3::where('join_kla2', $request->klasifikasi_dua_id)->max('code');
            $klasifikasi1 = Klasifikasi1::find($request->klasifikasi_satu_id);
            $klasifikasi2 = Klasifikasi2::find($request->klasifikasi_dua_id);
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
            log_action(Auth::user()->username, text_log());

            $kode_item = $klasifikasi1->code.$klasifikasi2->code.$code;

            $insert = Tb_stok::create([
                'nama_barang' => strtoupper($request['nama_item']),
                'jenis_barang' => $request['jenis_barang'],
                'qty_barang' => $request['qty_barang'],
                'qty_minimum' => $request['qty_minimum'],
                'satuan' => $request['satuan'],
                'kd_area' => Auth::user()->akses,
                'del_stat' => false,
                'kategori' => $request['kategori'],
                'id_kla_3' => $klasifikasi->id,
                'kode_item' => $kode_item
            ]);
            log_action(Auth::user()->username, text_log());
            
            if (!empty($kode_line) && is_array($kode_line)) {
                foreach($kode_line as $i => $list){
                    if (!empty($list)) {
                        TbPemakaian::create([
                            'id_line'    => $list,
                            'id_barang'  => $insert->id,
                            'jumlah_max' => $request['batas_penggunaan'][$i]
                        ]);
                        log_action(Auth::user()->username, text_log());
                    }
                }
            }
        }else{
            $insert = Tb_stok::create([
                'nama_barang' => strtoupper($request['nama_barang']),
                'jenis_barang' => strtoupper($request['jenis_barang']),
                'kd_barang' => $request['kd_barang'],
                'qty_barang' => $request['qty_barang'],
                'qty_minimum' => $request['qty_minimum'],
                'satuan' => $request['satuan'],
                'kd_area' => Auth::user()->akses,
                'del_stat' => false,
                'kategori' => $request['kategori']
            ]);
        }
        if($insert){
            log_action(Auth::user()->username, text_log());
            return Redirect::route('barang.index')->with(['message' => 'berhasil..! di tambah !','alert-type' => 'success']);
        }else{
            return Redirect::back()->with(['message' => 'gagal..! di tambah !','alert-type' => 'error']);
        }
    }

    public function update(Request $request, $id)
    {
        $kode_line = $request['kode_line'];
        $list_id = $request['id_list'];
        // $count = count($list_id)-1;
        $count = count($list_id ?? []) - 1;
        $data = Tb_stok::with('get_klasifikasi3')->find($id);
        if(Auth::user()->akses == "P"){
            $stok = Tb_stok::findOrFail($id);
            $updateData = [
                'nama_barang'  => strtoupper($request->nama_barang),
                'jenis_barang' => $request->jenis_barang,
                'kd_barang'    => $request->kd_barang,
                'qty_barang'   => $request->qty_barang,
                'qty_minimum'  => $request->qty_minimum,
                'satuan'       => $request->satuan,
                'kategori'     => $request->kategori,
            ];
            if ($request->klasifikasi_dua_id != $stok->get_klasifikasi3->join_kla2) {
                $lastKla3 = Klasifikasi3::where('join_kla2', $request->klasifikasi_dua_id)->latest('code')->first();
                $newCode = $lastKla3 ? str_pad((int)$lastKla3->code + 1, 3, '0', STR_PAD_LEFT) : '001';
                $newKla3 = new Klasifikasi3();
                $newKla3->code = $newCode;
                $newKla3->name = strtoupper($request->nama_barang);
                $newKla3->join_kla2 = $request->klasifikasi_dua_id;
                $newKla3->save();
                $klasifikasi1 = Klasifikasi1::find($request->klasifikasi_satu_id);
                $klasifikasi2 = Klasifikasi2::find($request->klasifikasi_dua_id);
                $updateData['id_kla_3'] = $newKla3->id;
                $updateData['kode_item'] = $klasifikasi1->code . $klasifikasi2->code . $newCode;
                Klasifikasi3::destroy($stok->id_kla_3);
            }
            $stok->update($updateData);      
            if (!empty($kode_line) && is_array($kode_line)) {
                foreach($kode_line as $i => $list){
                    if($i<=$count){
                        $list_update = TbPemakaian::find($list_id[$i])->update([
                            'id_line'    => $list,
                            'jumlah_max' => $request['batas_penggunaan'][$i]
                        ]);
                    }else{
                        $list_insert = TbPemakaian::create([
                            'id_line'    => $list,
                            'id_barang'  => $id,
                            'jumlah_max' => $request['batas_penggunaan'][$i]
                        ]);
                    }
                }
            }
            log_action(Auth::user()->username, text_log());
            if($updateData){
                log_action(Auth::user()->username, text_log());
                return Redirect::route('barang.index')->with(['message' => 'berhasil..! di ubah !','alert-type' => 'success']);
            }else{
                return Redirect::back()->with(['message' => 'gagal..! di ubah !','alert-type' => 'error']);
            }
        }else{
            $update = Tb_stok::find($id)->update([
                'nama_barang' => $request['nama_barang'],
                'jenis_barang' => $request['jenis_barang'],
                'kd_barang' => $request['kd_barang'],
                'qty_barang' => $request['qty_barang'],
                'qty_minimum' => $request['qty_minimum'],
                'satuan' => $request['satuan'],
                'kategori' => $request['kategori'],
            ]);

            if($update){
                log_action(Auth::user()->username, text_log());
                return Redirect::route('barang.index')->with(['message' => 'berhasil..! di ubah !','alert-type' => 'success']);
            }else{
                return Redirect::back()->with(['message' => 'gagal..! di ubah !','alert-type' => 'error']);
            }
        }
    }

    public function destroy($id)
    {
        $data = Tb_stok::find($id);
        $kla3 = Klasifikasi3::find($data->id_kla_3);

        if ($kla3) {
            $hapus_kla3 = $kla3->delete();
            $delete = Tb_stok::find($id)->delete();
        } else {
            $delete = Tb_stok::find($id)->update([
                'del_stat'  => true
            ]);
        }

        if($delete){
            log_action(Auth::user()->username, text_log());
            return Redirect::back()->with(['message' => 'berhasil..! di hapus !','alert-type' => 'success']);
        }else{
            return Redirect::back()->with(['message' => 'gagal..! di hapus !','alert-type' => 'error']);
        }
    }

    public function cari_stok(Request $request)
    {
        $cari = $request->get('q');
        $by = $request->get('cari');
        $sort = $request->get('sortby');

        if($by == 'nama'){
            $query =  Tb_stok::where('nama_barang', 'like', '%'.$cari.'%');
        }else{
            $query =  Tb_stok::where('kode_item', 'like', '%'.$cari.'%');
        }
        
        if(Auth::user()->akses =='root'){
            $datas = $query->where('del_stat', 0);
        }else{
            $datas =  $query->where('del_stat', 0)->where('kd_area', Auth::user()->akses);
        }

        if(!empty($sort)){
            if($sort == 'stok_terendah'){
                $datas = $query->where('qty_barang','>', 0)->orderBy('qty_barang', 'asc')->paginate();
            }elseif($sort == 'stok_terbanyak'){
                $datas = $query->where('qty_barang','>', 0)->orderBy('qty_barang', 'desc')->paginate();
            }else{
                $datas = $query->where('qty_barang', 0)->orderBy('qty_barang', 'asc')->paginate();
            }
        }else{
            $datas = $query->paginate();
        }

        $datas->appends($request->only('cari', 'q', 'sortby'));
        $satuan = TbSatuanNew::all();
        return view('stok.index', compact('datas', 'satuan'));
    }

    // public function get_data_barang($id)
    // {
    //     $data = Tb_stok::with('get_sat')->find($id);
    //     return $data;
    // }

    // public function data_barang_pabrik()
    // { 
    //     $datas = Tb_stok::where('del_stat', '=', 0)->where('kd_area', '=', "P")->latest('created_at')->paginate(20);
    //     $satuan = Satuan::all();
    //     return view('stok.data_barang_pabrik', compact('datas','satuan'));
    // }

    public function show($id)
    {
        $datas = Log_barang::with(['pengambilan','pengambilan.get_list','permintaan','permintaan.get_list','permintaan.get_list.get_ppic'])
                ->where('id_barang', $id)
                ->orderBy('created_at', 'desc')
                ->paginate(10);
        // dd($datas);
        return view('stok.history_item', compact('datas'));

        // $datas = Log_barang::where('id_barang','=',$id)->paginate(10);
        // return view('stok.history_item', compact('datas'));
    }

    public function delete_list_line($id)
    {
        $delete = TbPemakaian::find($id)->delete();
        if($delete){
            // log_action(Auth::user()->username, text_log());
            return Redirect::back()->with(['message' => 'berhasil..! dihapus !','alert-type' => 'success']);
        }else{
            return Redirect::back()->with(['message' => 'gagal..! dihapus !','alert-type' => 'error']);
        }
    }

    public function edit($id)
    {
        $masa_pakai = ItemPeriods::all();
        $satuan = TbSatuanNew::all();
        $klasifikasi_satu = Klasifikasi1::all();
        $klasifikasi_dua = Klasifikasi2::all();
        $kode_line = Lines::with('division')->get();
        $data = Tb_stok::with('get_klasifikasi3')->with('get_list_pemakaian')->with('get_list_pemakaian.get_kode_line')->with('get_list_pemakaian.get_kode_line.division')->with('get_sat_new')->with('get_klasifikasi3.get_klasifikasi2')->with('get_klasifikasi3.get_klasifikasi2.get_klasifikasi1')->findorfail($id);
        return view('stok.edit', compact('data','satuan','kode_line','masa_pakai','klasifikasi_satu','klasifikasi_dua'));
    }

    // public function stok_asset()
    // {
    //     $datas = Tb_stok::select(
    //                 'klasifikasi3s.name',
    //                 'tb_stoks.*',
    //                 DB::raw('detail.total_asset'),
    //                 DB::raw('CONCAT(klasifikasi1s.code, klasifikasi2s.code, klasifikasi3s.code) AS kode_item')
    //             )
    //             ->leftJoin(DB::raw('(
    //                 SELECT id_barang, COUNT(id) as total_asset
    //                 FROM tb_detail_stoks
    //                 GROUP BY id_barang
    //             ) as detail'), function ($join) {
    //                 $join->on('tb_stoks.id', '=', 'detail.id_barang');
    //             })
    //             ->join('klasifikasi3s', 'tb_stoks.id_kla_3', '=', 'klasifikasi3s.id')
    //             ->join('klasifikasi2s', 'klasifikasi3s.join_kla2', '=', 'klasifikasi2s.id')
    //             ->join('klasifikasi1s', 'klasifikasi2s.join_kla1', '=', 'klasifikasi1s.id')
    //             ->where('tb_stoks.kd_area', Auth::user()->akses)
    //             ->where('tb_stoks.del_stat', 0)
    //             ->paginate(10);

    //     $items = Klasifikasi3::select(
    //                 'klasifikasi3s.id',
    //                 'klasifikasi3s.name',
    //                 'klasifikasi1s.code as code1',
    //                 'klasifikasi2s.code as code2',
    //                 'klasifikasi3s.code as code3',

    //                 DB::raw("CONCAT(klasifikasi1s.code,klasifikasi2s.code,klasifikasi3s.code) as kode_item"),

    //                 DB::raw("
    //                     CONCAT(
    //                         'ASSET',
    //                         DATE_FORMAT(CURDATE(),'%y'),
    //                         '-',
    //                         CONCAT(klasifikasi1s.code,klasifikasi2s.code,klasifikasi3s.code),
    //                         '-',
    //                         LPAD(
    //                             COALESCE(
    //                                 MAX(
    //                                     CASE
    //                                         WHEN SUBSTRING_INDEX(tb_detail_stoks.nomor_asset,'-',2) =
    //                                         CONCAT(
    //                                             'ASSET',
    //                                             DATE_FORMAT(CURDATE(),'%y'),
    //                                             '-',
    //                                             CONCAT(klasifikasi1s.code,klasifikasi2s.code,klasifikasi3s.code)
    //                                         )
    //                                         THEN CAST(SUBSTRING_INDEX(tb_detail_stoks.nomor_asset,'-',-1) AS UNSIGNED)
    //                                     END
    //                                 ),0
    //                             ) + 1,
    //                         4,'0')
    //                     ) as next_nomor_asset
    //                 ")
    //             )
    //             ->join('klasifikasi2s','klasifikasi3s.join_kla2','=','klasifikasi2s.id')
    //             ->join('klasifikasi1s','klasifikasi2s.join_kla1','=','klasifikasi1s.id')
    //             ->leftJoin('tb_stoks','tb_stoks.id_kla_3','=','klasifikasi3s.id')
    //             ->leftJoin('tb_detail_stoks','tb_detail_stoks.id_barang','=','tb_stoks.id')
    //             ->groupBy(
    //                 'klasifikasi3s.id',
    //                 'klasifikasi3s.name',
    //                 'klasifikasi1s.code',
    //                 'klasifikasi2s.code',
    //                 'klasifikasi3s.code'
    //             )
    //             ->get();
    //     $masa_pakai = ItemPeriods::all();
    //     $satuan = TbSatuanNew::all(); 
    //     return view('asset.stok_asset.index', compact('datas', 'satuan', 'masa_pakai', 'items'));
    // } 

    // public function stok_store(Request $request)
    // {
    //     $cari = Tb_stok::where('kd_area', Auth::user()->akses)->where('id_kla_3', '=', $request['barang'])->exists();
    //     $nama_item = Tb_stok::where('id_kla_3', '=', $request['barang'])->get();
    //     if($request['kategori_barang'] == 0){
    //         if($cari){
    //             return back()->with('error', 'Data sudah ada');
    //         }else{
    //             $insert = Tb_stok::create([ 
    //                 'id_kla_3' => strtoupper($request['barang']),
    //                 'jenis_barang' => strtoupper($request['jenis_barang']),
    //                 'qty_barang' => strtoupper($request['qty_barang']),
    //                 'qty_minimum' => strtoupper($request['qty_minimum']),
    //                 'satuan' => strtoupper($request['satuan']),
    //                 'masa_pakai' => strtoupper($request['masa_pakai']),
    //                 'kd_area' => Auth::user()->akses,
    //                 'kategori' => strtoupper($request['kategori_barang']),
    //                 'del_stat' => false,
    //                 'nama_barang' => $nama_item
    //             ]);
    //         }
    //     }elseif($request['kategori_barang'] == 1){
    //         if($cari){
    //             $insert = TbDetailStok::create([
    //                 'id_barang' => strtoupper($request['barang']),
    //                 'nomor_asset' => strtoupper($request['next_nomor_asset']),
    //                 'service_berkala' => strtoupper($request['service_asset']),
    //                 'waktu_service' => strtoupper($request['lama_service_asset']),
    //                 'pajak' => strtoupper($request['pajak_barang']),
    //                 'tanggal_jatuh_tempo' => strtoupper($request['tanggal_jatuh_tempo']),
    //                 'kondisi_barang' => strtoupper($request['kondisi']),
    //                 'detail_barang' => strtoupper($request['detail']),
    //                 'status'=> 0,
    //                 'sn'=> strtoupper($request['sn']),
    //             ]);
    //         }else{
    //             $insert = Tb_stok::create([
    //                 'id_kla_3' => strtoupper($request['barang']),
    //                 'jenis_barang' => strtoupper($request['jenis_barang']),
    //                 'qty_barang' => strtoupper($request['qty_barang']),
    //                 'qty_minimum' => strtoupper($request['qty_minimum']),
    //                 'satuan' => strtoupper($request['satuan']),
    //                 'kd_area' => Auth::user()->akses,
    //                 'kategori' => strtoupper($request['kategori_barang']),
    //                 'del_stat' => false,
    //                 'nama_barang' => $nama_item
    //             ]);
    //             $insert = TbDetailStok::create([
    //                 'id_barang' => strtoupper($request['barang']),
    //                 'nomor_asset' => strtoupper($request['next_nomor_asset']),
    //                 'service_berkala' => strtoupper($request['service_asset']),
    //                 'waktu_service' => strtoupper($request['lama_service_asset']),
    //                 'pajak' => strtoupper($request['pajak_barang']),
    //                 'tanggal_jatuh_tempo' => strtoupper($request['tanggal_jatuh_tempo']),
    //                 'kondisi_barang' => strtoupper($request['kondisi']),
    //                 'detail_barang' => strtoupper($request['detail']),
    //                 'status'=> 0,
    //                 'sn'=> strtoupper($request['sn'])
    //             ]);
    //         }
    //     }
    //     if($insert){
    //         // log_action(Auth::user()->username, text_log());
    //         return Redirect::route('stok_asset')->with(['message' => 'berhasil..! di tambah !','alert-type' => 'success']);
    //     }else{
    //         return Redirect::back()->with(['message' => 'gagal..! di tambah !','alert-type' => 'error']);
    //     }        
    // }

    // public function cetak_barcode($kode)
    // {
    //     $barang = Tb_stok::where('kode_item', $kode)->firstOrFail();        
    //     return view('stok.barcode_print', compact('barang'));
    // }
}
