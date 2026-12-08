<?php

namespace App\Http\Controllers\Api;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Auth;
use App\Model\Tb_permintaan;
use App\Model\Tb_pengambilan;
use App\Model\List_permintaan;
use App\Model\TbPermintaanNew;
use App\Model\Tb_stok;
use App\Model\Log_barang;
use App\Model\Satuan;
use Carbon\Carbon;
use Illuminate\Support\Facades\Redirect;
use PDF;
use Illuminate\Support\Facades\Response;
use Illuminate\Support\Facades\DB;

class ApiController extends Controller
{
    public function all_pembelian()
    { 
        $datas = Tb_permintaan::with('get_list')->where('status', '<', 4)->latest('created_at')->paginate(20);
        if($datas->count() > 0){
            return response($datas->toJson(JSON_PRETTY_PRINT), 200);
        }else{
            return response()->json(['error' => true], 201);
        }
    }

    public function pembelian_import()
    { 
        $datas = Tb_permintaan::with('get_list')->where('jenis_kat', '=', 2)->latest('created_at')->paginate(20);
        if($datas->count() > 0){
            return response($datas->toJson(JSON_PRETTY_PRINT), 200);
        }else{
            return response()->json(['error' => true], 201);
        }
    }

    public function pengambilan_pabrik()
    { 
        $datas = log_barang::with('get_barang')->with('get_barang.get_sat')->where('no_ref', 'like', '%/PEN-P/%')->latest('created_at')->paginate(20);

        if($datas->count() > 0){
            return response($datas->toJson(JSON_PRETTY_PRINT), 200);
        }else{
            return response()->json(['error' => true], 201);
        }
    }

    public function barang_pabrik()
    { 
        $datas = Tb_stok::where('del_stat', '=', 0)->where('kd_area', '=', "P")->latest('created_at')->paginate(20);
        if($datas->count() > 0){
            return response($datas->toJson(JSON_PRETTY_PRINT), 200);
        }else{
            return response()->json(['error' => true], 201);
        }
    }

    public function show_pembelian($id)
    { 
        $data = Tb_permintaan::with('get_list')->findorfail($id);
        if($data->count() > 0){
            return response($data->toJson(JSON_PRETTY_PRINT), 200);
        }else{
            return response()->json(['error' => true], 201);
        }
    }

    public function search_pembelian(Request $request)
    { 
        $no_permintaan = $request['no_permintaan'];
        $urgensi = $request['urgensi'];
        $lok_area = $request['lok_area'];
        $progres_po = $request['progres_po'];
        $jenis_kat = $request['kategori'];
        
        if($no_permintaan !=""){
            $datas = Tb_permintaan::with('get_list')->where('no_permintaan', 'like', $no_permintaan.'%')->paginate(20);
            if($datas->count() > 0){
                return response($datas->toJson(JSON_PRETTY_PRINT), 200);
            }else{
                $datas = Tb_permintaan::whereHas('get_list', function ($query) use($no_permintaan)
                {
                     $query->where('nama_item', 'like', '%'.$no_permintaan.'%');
                })->latest('created_at')->paginate(20);
                return response($datas->toJson(JSON_PRETTY_PRINT), 200);
            }
        }else{
            $datas = Tb_permintaan::with('get_list');
            if($urgensi !=""){
                $datas = $datas->where('urgensi', $urgensi);
            }
            if($lok_area !=""){
                $datas = $datas->where('lok_area', $lok_area);
            }
            if($progres_po !=""){
                $datas = $datas->where('progres_po', $progres_po);
            }
            if($jenis_kat !=""){
                $datas = $datas->where('jenis_kat', $jenis_kat);
            }
            $datas = $datas->latest('created_at')->paginate(20);
            return response($datas->toJson(JSON_PRETTY_PRINT), 200);
        }
    }

    public function update_progres(Request $request)
    { 
        $id = $request['id_permintaan'];
        $progres = $request['progres_po'];
        $update = Tb_permintaan::find($id);
        $update->progres_po = $progres;
        $update->status = 2;
        $update->save();
        if($update){
            return response()->json('progres berhasil diupdate..', 204);
        }else{
            return response()->json('progres gagal diupdate..', 400);
        }
    }

    public function update_progres_po(Request $request)
    { 
        $no_permintaan = $request['no_permintaan'];
        $progres = $request['progres_po'];
        $update = Tb_permintaan::where('no_permintaan', $no_permintaan)->first();
        $update->progres_po = $progres;
        $update->status = 2;
        $update->save();
        if($update){
            return response()->json('progres berhasil diupdate..', 204);
        }else{
            return response()->json('progres gagal diupdate..', 400);
        }
    }

    //API INV PABRIK (SKU)
    public function all_pembelian_new()
    { 
        $datas = TbPermintaanNew::with('get_list')->with('get_list.get_brg')->with('get_list.get_brg')->with('get_list.get_brg.get_nama_barang')->with('get_list.get_brg.get_nama_barang.get_klasifikasi2')->with('get_list.get_brg.get_nama_barang.get_klasifikasi2.get_klasifikasi1')->where('status', '=', 2)->latest('created_at')->paginate(20);
        if($datas->count() > 0){
            return response($datas->toJson(JSON_PRETTY_PRINT), 200);
        }else{
            return response()->json(['error' => true], 201);
        }
    }
}
