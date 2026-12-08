<?php

namespace App\Http\Controllers;

use App\Model\Classification;
use App\Model\Klasifikasi1;
use App\Model\Klasifikasi2;
use App\Model\Klasifikasi3;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Redirect;
use Log;
use DataTables;

class ClassificationController extends Controller{

    public function index(Request $request){
        $datas = Klasifikasi3::from('klasifikasi3s')
            ->join('klasifikasi2s', 'klasifikasi2s.id', '=', 'klasifikasi3s.join_kla2')
            ->join('klasifikasi1s', 'klasifikasi1s.id', '=', 'klasifikasi2s.join_kla1')
            ->select(
                'klasifikasi1s.name as klasifikasi_level1',
                'klasifikasi1s.code as kode_level1',
                'klasifikasi2s.name as klasifikasi_level2',
                'klasifikasi2s.code as kode_level2',
                'klasifikasi3s.name as nama_item',
                'klasifikasi3s.code as kode_level3',
                DB::raw("CONCAT(klasifikasi1s.code, klasifikasi2s.code, klasifikasi3s.code) as kode_item_sku")
            )
            ->orderBy('kode_item_sku', 'asc')
            ->paginate(10);
        $klasifikasi_satu = Klasifikasi1::all();
        $klasifikasi_dua = Klasifikasi2::all();
        return view('klasifikasi.index', compact('datas','klasifikasi_satu','klasifikasi_dua'));
    }

    public function cari_klasifikasi(Request $request)
    {
        $cari = $request->get('q');
        $by = $request->get('cari');
        if($by == 'kode_item'){
            $query = Klasifikasi3::from('klasifikasi3s')
                ->join('klasifikasi2s', 'klasifikasi2s.id', '=', 'klasifikasi3s.join_kla2')
                ->join('klasifikasi1s', 'klasifikasi1s.id', '=', 'klasifikasi2s.join_kla1')
                ->select(
                    'klasifikasi1s.name as klasifikasi_level1',
                    'klasifikasi1s.code as kode_level1',
                    'klasifikasi2s.name as klasifikasi_level2',
                    'klasifikasi2s.code as kode_level2',
                    'klasifikasi3s.name as nama_item',
                    'klasifikasi3s.code as kode_level3',
                    DB::raw("CONCAT(klasifikasi1s.code, klasifikasi2s.code, klasifikasi3s.code) as kode_item_sku"))
                ->where(DB::raw("CONCAT(klasifikasi1s.code, klasifikasi2s.code, klasifikasi3s.code)"), 'like', '%'.$cari.'%');
        }elseif($by == 'name'){
            $query = Klasifikasi3::from('klasifikasi3s')
                ->join('klasifikasi2s', 'klasifikasi2s.id', '=', 'klasifikasi3s.join_kla2')
                ->join('klasifikasi1s', 'klasifikasi1s.id', '=', 'klasifikasi2s.join_kla1')
                ->select(
                    'klasifikasi1s.name as klasifikasi_level1',
                    'klasifikasi1s.code as kode_level1',
                    'klasifikasi2s.name as klasifikasi_level2',
                    'klasifikasi2s.code as kode_level2',
                    'klasifikasi3s.name as nama_item',
                    'klasifikasi3s.code as kode_level3',
                    DB::raw("CONCAT(klasifikasi1s.code, klasifikasi2s.code, klasifikasi3s.code) as kode_item_sku"))
                ->where('klasifikasi1s.name', 'like', '%'.$cari.'%')
                ->orWhere('klasifikasi2s.name', 'like', '%'.$cari.'%')
                ->orWhere('klasifikasi3s.name', 'like', '%'.$cari.'%');
        }elseif($by == 'code1'){        
            $query = Klasifikasi3::from('klasifikasi3s')
                ->join('klasifikasi2s', 'klasifikasi2s.id', '=', 'klasifikasi3s.join_kla2')
                ->join('klasifikasi1s', 'klasifikasi1s.id', '=', 'klasifikasi2s.join_kla1')
                ->select(
                    'klasifikasi1s.name as klasifikasi_level1',
                    'klasifikasi1s.code as kode_level1',
                    'klasifikasi2s.name as klasifikasi_level2',
                    'klasifikasi2s.code as kode_level2',
                    'klasifikasi3s.name as nama_item',
                    'klasifikasi3s.code as kode_level3',
                    DB::raw("CONCAT(klasifikasi1s.code, klasifikasi2s.code, klasifikasi3s.code) as kode_item_sku"))
                ->where('klasifikasi1s.code', 'like', '%'.$cari.'%');
        }elseif($by == 'code2'){        
            $query = Klasifikasi3::from('klasifikasi3s')
                ->join('klasifikasi2s', 'klasifikasi2s.id', '=', 'klasifikasi3s.join_kla2')
                ->join('klasifikasi1s', 'klasifikasi1s.id', '=', 'klasifikasi2s.join_kla1')
                ->select(
                    'klasifikasi1s.name as klasifikasi_level1',
                    'klasifikasi1s.code as kode_level1',
                    'klasifikasi2s.name as klasifikasi_level2',
                    'klasifikasi2s.code as kode_level2',
                    'klasifikasi3s.name as nama_item',
                    'klasifikasi3s.code as kode_level3',
                    DB::raw("CONCAT(klasifikasi1s.code, klasifikasi2s.code, klasifikasi3s.code) as kode_item_sku"))
                ->where('klasifikasi2s.code', 'like', '%'.$cari.'%');
        }else{
            $query = Klasifikasi3::from('klasifikasi3s')
                ->join('klasifikasi2s', 'klasifikasi2s.id', '=', 'klasifikasi3s.join_kla2')
                ->join('klasifikasi1s', 'klasifikasi1s.id', '=', 'klasifikasi2s.join_kla1')
                ->select(
                    'klasifikasi1s.name as klasifikasi_level1',
                    'klasifikasi1s.code as kode_level1',
                    'klasifikasi2s.name as klasifikasi_level2',
                    'klasifikasi2s.code as kode_level2',
                    'klasifikasi3s.name as nama_item',
                    'klasifikasi3s.code as kode_level3',
                    DB::raw("CONCAT(klasifikasi1s.code, klasifikasi2s.code, klasifikasi3s.code) as kode_item_sku"))
                ->where('klasifikasi3s.code', 'like', '%'.$cari.'%');
        }
        // log_action(Auth::user()->username, text_log());
        $datas = $query->paginate();
        $datas->appends($request->only('cari', 'q'));
        $klasifikasi_satu = Klasifikasi1::all();
        $klasifikasi_dua = Klasifikasi2::all();
        return view('klasifikasi.index', compact('datas','klasifikasi_satu'));
    }

    public function cari_klasifikasi_1(Request $request)
    {
        $cari = $request->get('q');
        $by = $request->get('cari');
        if($by == 'name'){
            $query = Klasifikasi1::from('klasifikasi1s')
                ->where('name', 'like', '%'.$cari.'%')
                ->orderBy('name', 'asc');
        }elseif($by == 'code1'){        
            $query = Klasifikasi1::from('klasifikasi1s')
                ->where('code', 'like', '%'.$cari.'%')
                ->orderBy('name', 'asc');
        }
        // log_action(Auth::user()->username, text_log());
        $datas = $query->paginate();
        $datas->appends($request->only('cari', 'q'));
        return view('klasifikasi.lihat_klasifikasi', compact('datas'));
    }

    public function cari_klasifikasi_2(Request $request)
    {
        $cari = $request->get('q');
        $by = $request->get('cari');
        if($by == 'name'){
            $query = Klasifikasi2::from('klasifikasi2s')
                ->where('name', 'like', '%'.$cari.'%')
                ->orderBy('name', 'asc');
        }elseif($by == 'code1'){        
            $query = Klasifikasi2::from('klasifikasi2s')
                ->where('code', 'like', '%'.$cari.'%')
                ->orderBy('name', 'asc');
        }
        // log_action(Auth::user()->username, text_log());
        $datas = $query->paginate();
        $datas->appends($request->only('cari', 'q'));
        return view('klasifikasi.lihat_klasifikasi_2', compact('datas'));
    }

    public function cari_klasifikasi_3(Request $request)
    {
        $cari = $request->get('q');
        $by = $request->get('cari');
        if($by == 'name'){
            $query = Klasifikasi3::from('klasifikasi3s')
                ->where('name', 'like', '%'.$cari.'%')
                ->orderBy('name', 'asc');
        }elseif($by == 'code1'){        
            $query = Klasifikasi2::from('klasifikasi3s')
                ->where('code', 'like', '%'.$cari.'%')
                ->orderBy('name', 'asc');
        }
        // log_action(Auth::user()->username, text_log());
        $datas = $query->paginate();
        $datas->appends($request->only('cari', 'q'));
        return view('klasifikasi.lihat_klasifikasi_3', compact('datas'));
    }

    // public function edit(Request $request)
    // {
    //     $klasifikasi = Classification::find($request->id_klasifikasi);

    //     if (!$klasifikasi) {
    //         return response()->json(['message' => 'Data tidak ditemukan'], 404);
    //     }

    //     $klasifikasi->code = $request->kode;
    //     $klasifikasi->name = $request->nama;
    //     $klasifikasi->description = $request->keterangan;

    //     if ($klasifikasi->save()) {
    //         return response()->json(['message' => 'Berhasil disimpan']);
    //     } else {
    //         return response()->json(['message' => 'Gagal menyimpan'], 500);
    //     }
    // }

    public function klasifikasi_level_satu(Request $request)
    {
        $datas = Klasifikasi1::paginate(10);
        return view('klasifikasi.lihat_klasifikasi', compact('datas'));
    }

    public function klasifikasi_level_dua(Request $request)
    {
        $datas = Klasifikasi2::where('join_kla1', $request->id)->paginate(10);
        return response()->json($datas);
    }

    public function klasifikasi_level_tiga(Request $request){
        $datas = Klasifikasi3::where('join_kla2', $request->id_parent)->paginate(10);
        return response()->json($datas);
    }

    public function lihat_sub_tingkat_2($id)
    {
        $datas = Klasifikasi2::where('join_kla1', $id)->paginate(10);
        return view('klasifikasi.lihat_klasifikasi_2', compact('datas'));
    }

    public function lihat_sub_tingkat_3($id)
    {
        $datas = Klasifikasi3::where('join_kla2', $id)->paginate(10);
        return view('klasifikasi.lihat_klasifikasi_3', compact('datas'));
    }

    public function save_klasifikasi_satu(Request $request){
        $klasifikasi1 = Klasifikasi1::max('code');
        if (!$klasifikasi1) {
            $code = '001';
        } else {
            $code = str_pad(((int)$klasifikasi1) + 1, 3, '0', STR_PAD_LEFT);
        }
        $klasifikasi = new Klasifikasi1();
        $klasifikasi->code = $code;
        $klasifikasi->name = strtoupper($request->name);
        if($klasifikasi->save()){
            return redirect()->route('klasifikasi.index')->with(['message' => 'Berhasil.., Klasifikasi berhasil ditambahkan', 'alert-type' => 'success']);
        }else{
            return redirect()->route('klasifikasi.index')->with(['message' => 'Gagal..! Klasifikasi gagal ditambahkan', 'alert-type' => 'error']);
        }
    }

    public function save_klasifikasi_dua(Request $request){
        $klasifikasi2 = Klasifikasi2::where('join_kla1', $request->klasifikasi_id)->max('code');
        if (!$klasifikasi2) {
            $code = '001';
        } else {
            $code = str_pad(((int)$klasifikasi2) + 1, 3, '0', STR_PAD_LEFT);
        }
        $klasifikasi = new Klasifikasi2();
        $klasifikasi->code = $code;
        $klasifikasi->name = strtoupper($request->name);
        $klasifikasi->join_kla1 = $request->klasifikasi_id;
        if($klasifikasi->save()){
            return redirect()->route('klasifikasi.index')->with(['message' => 'Berhasil.., Klasifikasi berhasil ditambahkan', 'alert-type' => 'success']);
        }else{
            return redirect()->route('klasifikasi.index')->with(['message' => 'Gagal..! Klasifikasi gagal ditambahkan', 'alert-type' => 'error']);
        }
    }

    public function save_klasifikasi_tiga(Request $request){
        $klasifikasi3 = Klasifikasi3::where('join_kla2', $request->klasifikasi_dua_id)->max('code');
        if (!$klasifikasi3) {
            $code = '001';
        } else {
            $code = str_pad(((int)$klasifikasi3) + 1, 3, '0', STR_PAD_LEFT);
        }
        $klasifikasi = new Klasifikasi3();
        $klasifikasi->code = $code;
        $klasifikasi->name = strtoupper($request->name);
        $klasifikasi->join_kla2 = $request->klasifikasi_dua_id;
        if($klasifikasi->save()){
            return redirect()->route('klasifikasi.index')->with(['message' => 'Berhasil.., Klasifikasi berhasil ditambahkan', 'alert-type' => 'success']);
        }else{
            return redirect()->route('klasifikasi.index')->with(['message' => 'Gagal..! Klasifikasi gagal ditambahkan', 'alert-type' => 'error']);
        }
    }

    public function get_klasifikasi_dua(Request $request){
        $klasifikasi = Klasifikasi2::where('join_kla1', $request->id)->get();
        $lists = [];
        foreach($klasifikasi as $kla){
            $lists[]=[
                "id"=> $kla->id,
                "name" => $kla->name,
                "code" => $kla->code
            ];
        }
        $datas = [
            "data" => $lists
        ];
        return response()->json($datas);
    }

    public function get_klasifikasi_tiga(Request $request){
        $klasifikasi = Klasifikasi2::where('join_kla2', $request->id)->get();
        $lists = [];
        foreach($klasifikasi as $kla){
            $lists[]=[
                "id"=> $kla->id,
                "name" => $kla->name,
                "code" => $kla->code
            ];
        }
        $datas = [
            "data" => $lists
        ];
        return response()->json($datas);
    }

    public function update_klasifikasi1(Request $request, $id)
    {
        $update = Klasifikasi1::find($id)->update([
            'name' => strtoupper($request['name'])
        ]);
        // dd($id);
        if($update){
            // log_action(Auth::user()->username, text_log());
            return Redirect::back()->with(['message' => 'berhasil..! di ubah !','alert-type' => 'success']);
        }else{
            return Redirect::back()->with(['message' => 'gagal..! di ubah !','alert-type' => 'error']);
        }
    }

    public function update_klasifikasi2(Request $request, $id)
    {
        $update = Klasifikasi2::find($id)->update([
            'name' => strtoupper($request['name'])
        ]);
        // dd($id);
        if($update){
            // log_action(Auth::user()->username, text_log());
            return Redirect::back()->with(['message' => 'berhasil..! di ubah !','alert-type' => 'success']);
        }else{
            return Redirect::back()->with(['message' => 'gagal..! di ubah !','alert-type' => 'error']);
        }
    }

    public function update_klasifikasi3(Request $request, $id)
    {
        $update = Klasifikasi3::find($id)->update([
            'name' => strtoupper($request['name'])
        ]);
        // dd($id);
        if($update){
            // log_action(Auth::user()->username, text_log());
            return Redirect::back()->with(['message' => 'berhasil..! di ubah !','alert-type' => 'success']);
        }else{
            return Redirect::back()->with(['message' => 'gagal..! di ubah !','alert-type' => 'error']);
        }
    }
}