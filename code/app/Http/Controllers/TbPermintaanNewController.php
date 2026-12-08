<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Auth;
use App\Model\TbPermintaanNew;
use App\Model\TbListPermintaanNew;
use App\Model\TbStokPabrik;
use App\Model\TbSatuanNew;
use App\Model\Klasifikasi1;
use App\Model\Klasifikasi2;
use App\Model\Klasifikasi3;
use App\Model\Lines;
use App\Model\Ppic;
use Carbon\Carbon;
use Illuminate\Support\Facades\Redirect;
use PDF;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Response;
use DataTables;

class TbPermintaanNewController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        $datas = TbPermintaanNew::with('get_list')->with('get_kode_line')->with('get_ppic')->where('status', '<', 4)->latest('created_at')->paginate(20);
        $brg = TbStokPabrik::with('get_sat')->where('del_stat', 0)->where('kd_area', Auth::user()->akses)->get();
        return view('permintaan_new.index', compact('datas', 'brg'));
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
        $ppic = Ppic::all();
        $satuan = TbSatuanNew::all();
        return view('permintaan_new.create', compact('brg','kode_line','satuan','ppic')); 
    }

    public function store(Request $request)
    {
        $kode_item = $request['kode_item'];
        if(!empty($request->file('file_upload'))) {
            $attch = $request->file('file_upload');
            $attch_etc = $attch->getClientOriginalExtension();
            $fileUpload = 'attachment_'.$this->RandomStr().'.'.$attch_etc; 
            $file_dest = 'images/permintaan/';
            $upload = $attch->move('images/permintaan',$fileUpload);
            $fileUpload = $file_dest.$fileUpload;
        }else{
            $fileUpload = null;
        }
        $insert = TbPermintaanNew::create([
            'no_permintaan' => $this->auto_num(),
            'tgl_permintaan' => $request['tgl_permintaan'],
            'dibuat_oleh' => strtoupper($request['dibuat_oleh']),
            'lok_area' => Auth::user()->akses,
            'status' => 0,
            'batas_waktu' => strtoupper($request['batas_waktu']),
            'approved' => 0,
            'urgensi' => $request['urgensi'],
            'jenis_kat' => $request['jenis_kat'],
            'file_upload' => $fileUpload,
            'keterangan' => strtoupper($request['keterangan'])
        ]);
        // log_action(Auth::user()->username, text_log());
        if($insert){
            foreach($kode_item as $i => $list){
                if($request['kode_item'][$i] != null | $request['kode_item'][$i] != ""){ 
                    if(!empty($request->file('gambar')[$i])) {
                        $pic = $request->file('gambar')[$i];
                        $etc = $pic->getClientOriginalExtension();
                        $fileName = $this->RandomStr().'.'.$etc; 
                        $file_dest = 'images/permintaan/';
                        $upload = $pic->move('images/permintaan',$fileName);
                        $fileName = $file_dest.$fileName;
                    }else{
                        $fileName = null;
                    }
                    TbListPermintaanNew::create([
                        'id_join'           => $insert->id,
                        'id_barang'         => $list,
                        'nama_item'         => $this->nm_item($list),
                        'qty_permintaan'    => $request['qty'][$i],
                        'diminta_oleh'      => $request['ppic'][$i],
                        'id_line'           => $request['kode_line'][$i],
                        'qty_terima'        => 0,
                        'kategori'          => $request['kategori_barang'][$i],
                        'spesifikasi'       => $request['spesifikasi'][$i],
                        'sat_item'          => $request['satuan'][$i],
                        'gambar'            => $fileName,
                        'acc'               => true,
                        'nama_lain'         => $request['nama_lain'][$i]
                    ]);
                }
                // log_action(Auth::user()->username, text_log());
            }
            return Redirect::route('permintaan_new.index')->with(['message' => 'berhasil..! di buat !','alert-type' => 'success']);
        }else{
           return Redirect::back()->with(['message' => 'gagal..! di buat !','alert-type' => 'error']);
        }
    }

    public function nm_item($param)
    {
        $query = TbStokPabrik::with('get_nama_barang')->find($param);
        if($query){
            return $query->get_nama_barang->name;
        }else{
            return null;
        }
    }

    public function show($id)
    {
        $data = TbPermintaanNew::with('get_list')->with('get_list.get_brg')->with('get_list.get_brg')->with('get_list.get_brg.get_nama_barang')->with('get_list.get_brg.get_nama_barang.get_klasifikasi2')->with('get_list.get_brg.get_nama_barang.get_klasifikasi2.get_klasifikasi1')->findorfail($id);
        // dd($data); 
        return view('permintaan_new.show', compact('data'));
    }

    public function destroy($id)
    {
        $delete = TbPermintaanNew::findorfail($id)->update([
            'status' => 4
        ]);
        if($delete){
            // log_action(Auth::user()->username, text_log());
            return Redirect::back()->with(['message' => 'berhasil..! dihapus !','alert-type' => 'success']);
        }else{
            return Redirect::back()->with(['message' => 'gagal..! dihapus !','alert-type' => 'error']);
        }
    }

    private function auto_num()
    {
        $q = TbPermintaanNew::where('tgl_permintaan', 'like', '%'.date('Y').'%')->where('lok_area', Auth::user()->akses)->latest('created_at')->first();
        if ($q){
            $kode = floatval(substr($q['no_permintaan'],0,3)) + 1;
            $kode = str_pad($kode, 3, 0, STR_PAD_LEFT).'/'.$this->autotgl();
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
            return "PER-".Auth::user()->akses."/I/".$tahun;
            break;
        case 2:
            return "PER-".Auth::user()->akses."/II/".$tahun;
            break;
        case 3:
            return "PER-".Auth::user()->akses."/III/".$tahun;
            break;
        case 4:
            return "PER-".Auth::user()->akses."/IV/".$tahun;
            break;
        case 5:
            return "PER-".Auth::user()->akses."/V/".$tahun;
            break;
        case 6:
            return "PER-".Auth::user()->akses."/VI/".$tahun;
            break;
        case 7:
            return "PER-".Auth::user()->akses."/VII/".$tahun;
            break;
        case 8:
            return "PER-".Auth::user()->akses."/VIII/".$tahun;
            break;
        case 9:
            return "PER-".Auth::user()->akses."/IX/".$tahun;
            break;
        case 10:
            return "PER-".Auth::user()->akses."/X/".$tahun;
            break;
        case 11:
            return "PER-".Auth::user()->akses."/XI/".$tahun;
            break;
        case 12:
            return "PER-".Auth::user()->akses."/XII/".$tahun;
            break;
        }
    }

    public function cetak($id)
    {
        $data = TbPermintaanNew::with('get_list')->with('get_list.get_brg')->with('get_list.get_brg')->with('get_list.get_brg.get_nama_barang')->with('get_list.get_brg.get_nama_barang.get_klasifikasi2')->with('get_list.get_brg.get_nama_barang.get_klasifikasi2.get_klasifikasi1')->findorfail($id);
        $pdf = PDF::loadView('cetak.permintaan_new', compact('data'));
        if($pdf){
            TbPermintaanNew::find($id)->update([
                'status'    => 2
            ]);
        }
        // log_action(Auth::user()->username, text_log());
        return $pdf->download($data->no_permintaan.'.pdf');
        // return View('cetak.permintaan', compact('data'));
    }

    private function RandomStr($length = 20) {
        $characters = '0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ';
        $charactersLength = strlen($characters);
        $randomString = '';
        for ($i = 0; $i < $length; $i++) {
            $randomString .= $characters[rand(0, $charactersLength - 1)];
        }
        return $randomString;
    }

    public function edit($id)
    {
        $brgs = TbStokPabrik::from('tb_stok_pabriks')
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
        $data = TbPermintaanNew::with('get_list')->with('get_list.get_brg')->with('get_list.get_brg')->with('get_list.get_brg.get_sat')->with('get_list.get_brg.get_nama_barang')->with('get_list.get_brg.get_nama_barang.get_klasifikasi2')->with('get_list.get_brg.get_nama_barang.get_klasifikasi2.get_klasifikasi1')->findorfail($id);
        // dd($data);
        return view('permintaan_new.edit', compact('data', 'brgs','kode_line','ppic'));
    }

    public function delete_list($id)
    {
        $delete = TbListPermintaanNew::find($id)->delete();
        if($delete){
            // log_action(Auth::user()->username, text_log());
            return Redirect::back()->with(['message' => 'berhasil..! dihapus !','alert-type' => 'success']);
        }else{
            return Redirect::back()->with(['message' => 'gagal..! dihapus !','alert-type' => 'error']);
        }
    }

    public function add_list(Request $request)
    {
        if(!empty($request->file('add_gambar'))) {
            $pic = $request->file('add_gambar');
            $etc = $pic->getClientOriginalExtension();
            $fileName = $this->RandomStr().'.'.$etc; 
            $file_dest = 'images/permintaan/';
            $upload = $pic->move('images/permintaan',$fileName);
            $fileName = $file_dest.$fileName;
        }else{
            $fileName = null;
        }
        $add = TbListPermintaanNew::create([
            'id_join'           => $request['id_join'],
            'id_barang'         => $request['kode_item'],
            'nama_item'         => $this->nm_item($request['kode_item']),
            'qty_permintaan'    => $request['qty'],
            'qty_terima'        => 0,
            'kategori'          => $request['kategori_barang'],
            'spesifikasi'       => $request['add_spesifikasi'],
            'sat_item'          => $request['satuan'],
            'gambar'            => $fileName,
            'acc'               => true
        ]);
        if($add){
            // log_action(Auth::user()->username, text_log());
            return Redirect::back()->with(['message' => 'berhasil..! ditambah !','alert-type' => 'success']);
        }else{
           return Redirect::back()->with(['message' => 'gagal..! ditambah !','alert-type' => 'error']);
        }
    }

    public function update_list(Request $request, $id)
    {
        $update = TbListPermintaanNew::find($id);
        if(!empty($request->file('gambar'))) {
            $pic = $request->file('gambar');
            $etc = $pic->getClientOriginalExtension();
            $fileName = $this->RandomStr().'.'.$etc; 
            $file_dest = 'images/permintaan/';
            $upload = $pic->move('images/permintaan',$fileName);
            $fileName = $file_dest.$fileName;
        }else{
            $fileName = $update->gambar;
        }
        $update = $update->update([
            'id_barang' => $request['nama_barang'],
            'nama_item'    => $this->nm_item($request['nama_barang']),
            'spesifikasi'    => $request['add_spesifikasi'],
            'qty_permintaan' => $request['qty_permintaan'],
            'gambar'       => $fileName
        ]);
        // dd($update);
        if($update){
            // log_action(Auth::user()->username, text_log());
            return Redirect::back()->with(['message' => 'berhasil..! diubah !','alert-type' => 'success']);
        }else{
           return Redirect::back()->with(['message' => 'gagal..! diubah !','alert-type' => 'error']);
        }
    }

    public function update(Request $request, $id)
    {
        if(!empty($request->file('file_upload'))) {
            $attch = $request->file('file_upload');
            $attch_etc = $attch->getClientOriginalExtension();
            $fileUpload = 'attachment_'.$this->RandomStr().'.'.$attch_etc; 
            $file_dest = 'images/permintaan/';
            $upload = $attch->move('images/permintaan',$fileUpload);
            $fileUpload = $file_dest.$fileUpload;
        }else{
            $fileUpload = null;
        }

        $kode_item = $request['kode_item'];
        $list_id = $request['id_list'];
        $count = count($list_id)-1;

        $update = TbPermintaanNew::find($id)->update([
            'tgl_permintaan' => $request['tgl_permintaan'],
            'dibuat_oleh' => strtoupper($request['dibuat_oleh']),
            'lok_area' => Auth::user()->akses,
            'status' => 0,
            'batas_waktu' => strtoupper($request['batas_waktu']),
            'approved' => 0,
            'urgensi' => $request['urgensi'],
            'jenis_kat' => $request['jenis_kat'],
            'file_upload' => $fileUpload,
            'keterangan' => strtoupper($request['keterangan'])
        ]);
        if($update){
            foreach($kode_item as $i => $list){
                if(!empty($request->file('gambar')[$i])) {
                    $pic = $request->file('gambar')[$i];
                    $etc = $pic->getClientOriginalExtension();
                    $fileName = $this->RandomStr().'.'.$etc; 
                    $file_dest = 'images/permintaan/';
                    $upload = $pic->move('images/permintaan',$fileName);
                    $fileName = $file_dest.$fileName;
                }else{
                    $fileName = null;
                }
                if($i <= $count){
                    $list_update = TbListPermintaanNew::find($list_id[$i])->update([
                        'id_barang'         => $request['kode_item'][$i],
                        'nama_item'         => $this->nm_item($request['kode_item'][$i]),
                        'qty_permintaan'    => $request['qty'][$i],
                        'diminta_oleh'      => $request['ppic'][$i],
                        'id_line'           => $request['kode_line'][$i],
                        'qty_terima'        => 0,
                        'kategori'          => $request['kategori_barang'][$i],
                        'spesifikasi'       => $request['spesifikasi'][$i],
                        'sat_item'          => $request['satuan'][$i],
                        'gambar'            => $fileName,
                        'acc'               => true,
                        'nama_lain'         => $request['nama_lain'][$i]
                    ]);
                }else{
                    $list_insert = TbListPermintaanNew::create([
                        'id_join'           => $id,
                        'id_barang'         => $request['kode_item'][$i],
                        'nama_item'         => $this->nm_item($request['kode_item'][$i]),
                        'qty_permintaan'    => $request['qty'][$i],
                        'diminta_oleh'      => $request['ppic'][$i],
                        'id_line'           => $request['kode_line'][$i],
                        'qty_terima'        => 0,
                        'kategori'          => $request['kategori_barang'][$i],
                        'spesifikasi'       => $request['spesifikasi'][$i],
                        'sat_item'          => $request['satuan'][$i],
                        'gambar'            => $fileName,
                        'acc'               => true,
                        'nama_lain'         => $request['nama_lain'][$i]
                    ]);
                }
            }
            // log_action(Auth::user()->username, text_log());
            return Redirect::route('permintaan_new.index')->with(['message' => 'berhasil..! diubah !','alert-type' => 'success']);
        }else{
           return Redirect::back()->with(['message' => 'gagal..! diubah !','alert-type' => 'error']);
        }
    }
}
