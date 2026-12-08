<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Auth;
use App\Model\Tb_permintaan;
use App\Model\List_permintaan;
use App\Model\Tb_stok;
use App\Model\Satuan;
use Carbon\Carbon;
use App\Model\TbSatuanNew;
use App\Model\Klasifikasi1;
use App\Model\Klasifikasi2;
use App\Model\Klasifikasi3;
use App\Model\Lines;
use App\Model\Ppic;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Response;
use Illuminate\Support\Facades\Redirect;
use PDF;
use DataTables;

class TbPermintaanController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        $datas = Tb_permintaan::with('get_list')->where('status', '<', 4)->where('dibuat_oleh', Auth::user()->name)->latest('created_at')->paginate(20);
        $brg = Tb_stok::with('get_sat_new')->where('del_stat', 0)->where('kd_area', Auth::user()->akses)->get();
        if(Auth::user()->akses == "P"){ 
            return view('permintaan.index_pabrik', compact('datas', 'brg')); 
        }else{
            return view('permintaan.index', compact('datas', 'brg'));
        }
    }

    public function create()
    {
        if(Auth::user()->akses == "P"){
            $brg2 = Tb_stok::from('tb_stoks')
                ->leftJoin('klasifikasi3s', 'klasifikasi3s.id', '=', 'tb_stoks.id_kla_3')
                ->leftJoin('klasifikasi2s', 'klasifikasi2s.id', '=', 'klasifikasi3s.join_kla2')
                ->leftJoin('klasifikasi1s', 'klasifikasi1s.id', '=', 'klasifikasi2s.join_kla1')
                ->leftJoin('tb_satuan_news', 'tb_satuan_news.id', '=', 'tb_stoks.satuan')
                ->where('tb_stoks.kd_area', Auth::user()->akses)
                ->where('tb_stoks.del_stat', 0)
                ->select(
                    'tb_stoks.*',
                    'klasifikasi3s.name as nama_klasifikasi',
                    'tb_satuan_news.simbol_satuan as satuan_barang',
                    DB::raw("CONCAT(
                        COALESCE(klasifikasi1s.code, ''), 
                        COALESCE(klasifikasi2s.code, ''), 
                        COALESCE(klasifikasi3s.code, '')
                    ) as kode_item_sku")
                )
                ->orderBy('tb_stoks.updated_at', 'desc')
                ->get();
            $kode_line = Lines::all();
            $ppic = Ppic::all();
            $satuan = TbSatuanNew::all();
            return view('permintaan.create_pabrik', compact('brg2','kode_line','satuan','ppic')); 
        }else{
            $brg = Tb_stok::with('get_sat')->where('del_stat', 0)->where('kd_area','=',Auth::user()->akses)->orderBy('nama_barang')->get();
            return view('permintaan.create', compact('brg')); 
        }  
    }
    
    public function store(Request $request)
    {
        $kode_item = $request['kode_item'];
        if(Auth::user()->akses == "P"){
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
            $insert = Tb_permintaan::create([
                'no_permintaan' => $this->auto_num(),
                'tgl_permintaan' => $request['tgl_permintaan'],
                'dibuat_oleh' => strtoupper($request['dibuat_oleh']),
                'lok_area' => Auth::user()->akses,
                'status' => 0,
                'level_urgensi' => strtoupper($request['level_urgensi']),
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
                        List_permintaan::create([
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
            }
        }else{
            $id_barang = $request['id_barang'];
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
            $insert = Tb_permintaan::create([
                'no_permintaan' => $this->auto_num(),
                'tgl_permintaan' => $request['tgl_permintaan'],
                'dibuat_oleh' => strtoupper($request['dibuat_oleh']),
                'diminta_oleh' => strtoupper($request['diminta_oleh']),
                'departemen' => strtoupper($request['departemen']),
                'lok_area' => Auth::user()->akses,
                'urgensi' => $request['urgensi'],
                'jenis_kat' => $request['jenis_kat'],
                'file_upload' => $fileUpload,
                'keterangan' => strtoupper($request['keterangan']),
            ]);
            // log_action(Auth::user()->username, text_log());
            if($insert){
                foreach($id_barang as $i => $list){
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
                    List_permintaan::create([
                        'id_join'   => $insert->id,
                        'id_barang' => $list,
                        'qty_permintaan' => $request['qty'][$i],
                        'qty_terima'    => 0,
                        'spesifikasi'    => $request['spesifikasi'][$i],
                        'nama_item'    => $this->nm_item($list),
                        'sat_item'    => $request['satuan'][$i],
                        'gambar'    => $fileName,
                        'acc'   =>  true
                    ]);
                    // log_action(Auth::user()->username, text_log());
                }
            }
        }
        return Redirect::route('permintaan.index')->with(['message' => 'berhasil..! di buat !','alert-type' => 'success']);
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $data = Tb_permintaan::with('get_list')->with('get_list.get_brg')->findorfail($id);
        // dd($data);
        return view('permintaan.show', compact('data'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $data = Tb_permintaan::with('get_list')->findorfail($id);
        $brgs = Tb_stok::with('get_sat')->where('del_stat', 0)->orderBy('nama_barang')->get();
        // dd($brgs);
        return view('permintaan.edit', compact('data', 'brgs'));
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
        $update = Tb_permintaan::find($id)->update([
            'tgl_permintaan' => $request['tgl_permintaan'],
            'diminta_oleh' => strtoupper($request['diminta_oleh']),
            'departemen' => strtoupper($request['departemen']),
            'keterangan' => strtoupper($request['keterangan']),
            'urgensi' => $request['urgensi'],
            'jenis_kat' => $request['jenis_kat']
        ]);
        if($update){
            // log_action(Auth::user()->username, text_log());
            return Redirect::route('permintaan.edit', $id)->with(['message' => 'berhasil..! diubah !','alert-type' => 'success']);
        }else{
           return Redirect::back()->with(['message' => 'gagal..! diubah !','alert-type' => 'error']);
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
        $delete = Tb_permintaan::findorfail($id)->update([
            'status' => 4
        ]);
        if($delete){
            // log_action(Auth::user()->username, text_log());
            return Redirect::back()->with(['message' => 'berhasil..! dihapus !','alert-type' => 'success']);
        }else{
            return Redirect::back()->with(['message' => 'gagal..! dihapus !','alert-type' => 'error']);
        }
    }

    public function fix_number()
    {
        $params = Tb_permintaan::where('tgl_permintaan', 'like', '%'.date('Y').'%')->where('lok_area', 'G')->get();
        foreach ($params as $key => $value) {
            # code...
            $no = $key+1;
            $no_permintaan = explode("/", $value['no_permintaan']);
            $update = Tb_permintaan::find($value->id)->update([
                'no_permintaan' => $no."/PER-G/I/2025"
            ]);
            print $no_permintaan[0]."</br>";
        }
    }

    private function auto_num()
    {
        $q = Tb_permintaan::where('tgl_permintaan', 'like', '%'.date('Y').'%')->where('lok_area', Auth::user()->akses)->latest('created_at')->first();
        if ($q){
            $no_permintaan = explode("/", $q['no_permintaan']);
            $kode = floatval($no_permintaan[0]) + 1;
            // $kode = floatval(substr($q['no_permintaan'],0,3)) + 1;
            // $kode = str_pad($kode, 3, '0', STR_PAD_LEFT)."/".$this->autotgl();
            return $kode."/".$this->autotgl();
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

    public function v_permintaan($id)
    {
        $data = Tb_permintaan::with('get_list')->findorfail($id);
        return view('cetak.permintaan', compact('data'));
    }

    public function cetak($id)
    {
        $data = Tb_permintaan::with('get_list')->findorfail($id);
        $pdf = PDF::loadView('cetak.permintaan', compact('data'));
        if($pdf){
            Tb_permintaan::find($id)->update([
                'status'    => 2
            ]);
        }
        // log_action(Auth::user()->username, text_log());
        return $pdf->download($data->no_permintaan.'.pdf');
        // return View('cetak.permintaan', compact('data'));
    }

    private function list_gambar($id)
    {
        $datas = List_permintaan::where('id_join', $id)->get();
        if($datas){
            
        }
        return view('permintaan.gambar', compact('data', 'gambar'));
    }

    public function test_cetak()
    {
        $pdf = PDF::loadView('cetak.test');
        return $pdf->stream();
    }

    public function list_permintaan($id)
    {
        $datas = List_permintaan::with('get_brg')->where('id_join', $id)->get();
        return DataTables::of($datas)
        ->editColumn('gambar', function ($data) {
            if($data->gambar != null){
                return '<img src="'.asset($data->gambar).'" width="50px" height="50px">';
            }else{
                return '-';
            }
        })
        ->addColumn('aksi', function ($datas) {
            return '
            <div class="btn-group">
                <button type="button" onclick="editItem(`'. route('edit_list', $datas->id) .'`)" class="btn btn-xs btn-warning btn-flat"><i class="fa fa-edit"></i></button>
                <button type="button" onclick="deleteData(`'. route('delete_list', $datas->id) .'`)" class="btn btn-xs btn-danger btn-flat"><i class="fa fa-trash"></i></button>
            </div>';
        })->make(true);
    }

    public function edit_list($id)
    {
        $data = List_permintaan::findorfail($id);
        return response()->json($data);
    }

    public function add_list(Request $request)
    {
        // upload gambar //
        // dd($request->file('add_gambar'));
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
        $add = List_permintaan::create([
            'id_join' => $request['id_join'],
            'id_barang' => $request['add_id_barang'],
            'qty_permintaan' => $request['add_qty'],
            'qty_terima'    => 0,
            'spesifikasi'    => $request['add_spesifikasi'],
            'nama_item'    => $this->nm_item($request['add_id_barang']),
            'sat_item'    => $request['add_satuan'],
            'gambar'    => $fileName,
            'acc'   =>  true
        ]);
        if($add){
            log_action(Auth::user()->username, text_log());
            return Redirect::back()->with(['message' => 'berhasil..! ditambah !','alert-type' => 'success']);
        }else{
           return Redirect::back()->with(['message' => 'gagal..! ditambah !','alert-type' => 'error']);
        }
    }

    public function update_list(Request $request, $id)
    {
        // upload gambar //
        $update = List_permintaan::find($id);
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
            'spesifikasi'    => $request['spesifikasi'],
            'qty_permintaan' => $request['qty_permintaan'],
            'sat_item' => $request['sat_item'],
            'gambar'       => $fileName
        ]);
        // dd($update);
        if($update){
            log_action(Auth::user()->username, text_log());
            return Redirect::back()->with(['message' => 'berhasil..! diubah !','alert-type' => 'success']);
        }else{
           return Redirect::back()->with(['message' => 'gagal..! diubah !','alert-type' => 'error']);
        }
    }

    public function delete_list($id)
    {
        $delete = List_permintaan::find($id)->delete();
        if($delete){
            log_action(Auth::user()->username, text_log());
            return Redirect::back()->with(['message' => 'berhasil..! dihapus !','alert-type' => 'success']);
        }else{
            return Redirect::back()->with(['message' => 'gagal..! dihapus !','alert-type' => 'error']);
        }
    }

    public function nm_item($param)
    {
        $query = Tb_stok::find($param);
        if($query){
            return $query->nama_barang;
        }else{
            return null;
        }
    }

    public function sat_item($param)
    {
        $query = Satuan::find($param);
        if($query){
            return $query->nama_satuan;
        }else{
            return null;
        }
    }

    public function data_permintaan($param)
    {
        $data = List_permintaan::findorfail($param);
        return $data;
    }

    public function cari_permintaan(Request $request)
    {
        $text = $request['q'];
        $datas = Tb_permintaan::with('get_list')->where('status', '<', 4)->where('no_permintaan', 'like', '%'.$text.'%')->latest('created_at')->paginate(20);
        if($datas->count() == 0)
        {
            $datas = Tb_permintaan::whereHas('get_list', function ($query) use($text)
            {
                 $query->where('nama_item', 'like', '%'.$text.'%');
            })->where('status', '<', 4)->latest('created_at')->paginate(20);
        }
        $datas->appends($request->only('q'));
        log_action(Auth::user()->username, text_log());
        $brg = Tb_stok::with('get_sat')->get();
        return view('permintaan.index', compact('datas', 'brg'));
    }

    public function edit_permintaan(Request $request,$param)
    {
        dd($request);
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
}
