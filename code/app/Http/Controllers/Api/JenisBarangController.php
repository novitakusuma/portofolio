<?php

namespace App\Http\Controllers\Api;

use App\Model\Jenis_barang;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class JenisBarangController extends Controller
{
    //
    public function index(){
        $datas = Jenis_barang::get();
        return response($datas->toJson(JSON_PRETTY_PRINT), 200);
    }

    public function store(Request $request)
    {
        $jenis_barang = new Jenis_barang();
        $jenis_barang->nama_jenis = $request->input('nama_jenis');
        $success = $jenis_barang->save();

        if($success){
            return response()->json(["messages" => "berhasil tambah jenis barang"],201);
        }
        else{
            return response()->json(["messages" => "gagal tambah jenis barang"],201);
        }
    }
    public function edit(Request $request, int $id)
    {
        $jenis_barang = Jenis_barang::find($id);

        if(!is_null($jenis_barang)){
            $jenis_barang->nama_jenis = $request->input('nama_jenis');
            $success = $jenis_barang->save();
            if($success){
                return response()->json(["messages" => "berhasil edit jenis barang"],201);
            }
            else{
                return response()->json(["messages" => "gagal edit jenis barang"],401);
            }
        }
        else{
            return response()->json(["messages" => "jenis barang tidak ditemukan"],404);
        }

    }
}
