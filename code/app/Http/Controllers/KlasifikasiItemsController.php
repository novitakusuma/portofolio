<?php

namespace App\Http\Controllers;

use App\Model\Klasifikasi_items;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Log;
use DataTables;

class KlasifikasiItemsController extends Controller{

    public function index(Request $request){
        $klasifikasi_satu = Klasifikasi_items::whereNull('parent')->get();
        $search = $request->q;
        $q = Klasifikasi_items::where('level', '=', 1)->latest('code')->first();
        $kode_klasifikasi_satu = $q + 1;
        $datas = Klasifikasi_items::from('klasifikasi_items as L1')
            ->join('klasifikasi_items as L2', 'L2.parent', '=', 'L1.id')
            ->where('L1.level', 1)
            ->where('L2.level', 2)
            ->select(
                'L1.name as klasifikasi_level1',
                'L1.code as kode_level1',
                'L2.name as klasifikasi_level2',
                'L2.code as kode_level2',
                DB::raw("CONCAT(L1.code, L2.code) as kode_item_sku")
            )
            ->orderBy('kode_item_sku', 'asc')
            ->paginate();
        return view('klasifikasi_new.index', compact('datas','klasifikasi_satu','kode_klasifikasi_satu'));
    }

    public function data_klasifikasi_item(Request $request){
        $query = Klasifikasi_items::from('klasifikasi_items as L1')
            ->join('klasifikasi_items as L2', 'L2.parent', '=', 'L1.id')
            ->where('L1.level', 1)
            ->where('L2.level', 2);

        $datas = $query->select(
            'L1.name as klasifikasi_level1',
            'L1.code as kode_level1',
            'L2.name as klasifikasi_level2',
            'L2.code as kode_level2',
            DB::raw("CONCAT(L1.code, L2.code) as kode_item_sku")
        );
        return DataTables::of($datas)->addIndexColumn()->make(true);
    }

    public function edit(Request $request)
    {
        $klasifikasi = Klasifikasi_items::find($request->id_klasifikasi);

        if (!$klasifikasi) {
            return response()->json(['message' => 'Data tidak ditemukan'], 404);
        }

        $klasifikasi->code = $request->kode;
        $klasifikasi->name = $request->nama;
        $klasifikasi->description = $request->keterangan;

        if ($klasifikasi->save()) {
            return response()->json(['message' => 'Berhasil disimpan']);
        } else {
            return response()->json(['message' => 'Gagal menyimpan'], 500);
        }
    }


    public function klasifikasi_items_level_satu(Request $request){
        $datas = Klasifikasi_items::whereNull('parent')->get();
        return view('klasifikasi_new.lihat_klasifikasi', compact('datas'));
    }

    public function klasifikasi_items_level_dua(Request $request){
        $datas = Klasifikasi_items::where('level', 2)->where('parent', $request->id_parent)->get();
        return response()->json($datas);
    }

    public function save_klasifikasi_items_satu(Request $request){
        $q = Klasifikasi_items::where('level', '=', 1)->latest('code')->first();
        $kode = $q + 1;
        $klasifikasi = new Klasifikasi_items();
        $klasifikasi->code = $kode;
        $klasifikasi->name = $request->name;
        $klasifikasi->parent = null;
        $klasifikasi->level = 1;
        if($klasifikasi->save()){
            return redirect()->route('klasifikasi_items.index')->with(['message' => 'Berhasil.., Klasifikasi berhasil ditambahkan', 'alert-type' => 'success']);
        }else{
            return redirect()->route('klasifikasi_items.index')->with(['message' => 'Gagal..! Klasifikasi gagal ditambahkan', 'alert-type' => 'error']);
        }
    }

    public function save_klasifikasi_items_dua(Request $request){
        $klasifikasi = new Klasifikasi_items();
        $klasifikasi->code = $request->code;
        $klasifikasi->name = $request->name;
        $klasifikasi->parent = $request->klasifikasi_id;
        $klasifikasi->level = 2;
        if($klasifikasi->save()){
            return redirect()->route('klasifikasi_items.index')->with(['message' => 'Berhasil.., Klasifikasi berhasil ditambahkan', 'alert-type' => 'success']);
        }else{
            return redirect()->route('klasifikasi_items.index')->with(['message' => 'Gagal..! Klasifikasi gagal ditambahkan', 'alert-type' => 'error']);
        }
    }

    public function get_klasifikasi_items_dua(Request $request){
        $klasifikasi = Klasifikasi_items::where('parent', $request->id)->where('level',2)->get();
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

    private function klasifikasi_code1()
    {
        $q = Klasifikasi_items::where('level', '=', 1)->latest('id')->first();
        $kode = $q + 1;
        return $kode;
    }
}