<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Auth;
use App\Model\Tb_stok;
use App\Model\Tb_permintaan;
use App\Model\History_barang;
use App\Model\Lines;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\DB;

class ScanController extends Controller
{
    public function index()
    {
        $permintaan = DB::table('tb_permintaans')
            ->where('progres_po', 'DONE')
            ->get();
        return view('stok.scan_inbound', compact('permintaan'));
    }

    public function scan_pengambilan()
    {
        $kode_line = Lines::all();
        return view('stok.scan_outbound', compact('kode_line'));
    }

    public function getNomorPermintaan(Request $request)
    {
        $barcode = $request->barcode;
        $data = DB::table('list_permintaans as roi')
            ->join('tb_permintaans as ro', 'ro.id', '=', 'roi.id_join')
            ->join('tb_stoks as p', 'p.id', '=', 'roi.id_barang')
            ->where('p.kode_item', $barcode)
            ->where('ro.progres_po', 'DONE')
            ->select('ro.id', 'ro.no_permintaan')
            ->distinct()
            ->get();
        return response()->json($data);
    }

    private function auto_num()
    {
        $q = Tb_pengambilan::where('tgl_pengambilan', 'like', '%'.date('Y').'%')->where('lok_area', Auth::user()->akses)->latest('created_at')->first();
        if ($q){
            $kode = floatval(substr($q['no_pengambilan'],0,3)) + 1;
            $kode = str_pad($kode, 3, '0', STR_PAD_LEFT)."/".$this->autotgl();
            return $kode;
        }else{
            return "001/".$this->autotgl();
        }
    }

    public function reduceStock(Request $request)
    {
        $items = $request->input('items');
        if (empty($items)) {
            return response()->json(['message' => 'Daftar item kosong'], 400);
        }
        try {
            \DB::beginTransaction();
            foreach ($items as $item) {
                $barang = Tb_stok::where('kode_item', $item['barcode'])->first();
                if (!$barang) {
                    throw new \Exception("Barcode " . $item['barcode'] . " tidak ditemukan di database.");
                }
                if ($barang->qty_barang < $item['qty']) {
                    throw new \Exception("Stok barang " . $item['barcode'] . " tidak cukup.");
                }
                $barang->decrement('qty_barang', $item['qty']);

                $insert = Tb_pengambilan::create([
                    'no_pengambilan' => $this->auto_num(),
                    'tgl_pengambilan' => $request['tgl_pengambilan'], //
                    'dibuat_oleh' => strtoupper($request['dibuat_oleh']), //
                    'diminta_oleh' => $diminta_oleh, //
                    'departemen' => strtoupper($request['departemen']), //
                    'lok_area' => Auth::user()->akses,
                    'id_line' => $kode_line,
                ]);
                if($insert){
                    foreach($id_barang as $i => $list){
                        List_pengambilan::create([
                            'join_id'   => $insert->id,
                            'id_barang' => $list,
                            'qty_pengambilan'  => $request['qty'][$i],
                            'nama_item'    => $this->nm_item($list),
                            'sat_item'    => $request['satuan'][$i]
                        ]);
                        log_action(Auth::user()->username, text_log());
                    }
                    return Redirect::route('pengambilan.index')->with(['message' => 'berhasil..! di buat !','alert-type' => 'success']);
                }else{
                return Redirect::back()->with(['message' => 'gagal..! di buat !','alert-type' => 'error']);
                }
                
                
                
                // 5. Catat riwayat pengambilan (sesuaikan dengan tabel Anda)
                // Pengambilan::create([...]);
            }
            \DB::commit();
            return response()->json(['message' => 'Semua stok berhasil dipotong']);
        } catch (\Exception $e) {
            \DB::rollBack();
            return response()->json(['message' => $e->getMessage()], 422);
        }
    }

    public function tambahStock(Request $request)
    {
        $barcode = $request->barcode;
        $qty = $request->qty;
        $nomor_permintaan = $request->permintaan_id;
        $product = Tb_stok::from('tb_stoks')
                    ->leftJoin('klasifikasi3s', 'klasifikasi3s.id', '=', 'tb_stoks.id_kla_3')
                    ->leftJoin('klasifikasi2s', 'klasifikasi2s.id', '=', 'klasifikasi3s.join_kla2')
                    ->leftJoin('klasifikasi1s', 'klasifikasi1s.id', '=', 'klasifikasi2s.join_kla1')
                    ->select(
                        'tb_stoks.*', 
                        'klasifikasi3s.name'
                    )
                    ->where('tb_stoks.kd_area', Auth::user()->akses)
                    ->where('tb_stoks.del_stat', 0)
                    ->whereRaw("CONCAT(klasifikasi1s.code, klasifikasi2s.code, klasifikasi3s.code) = ?", [$barcode])
                    ->first();
        if ($product) {
            $insert = History_barang::create([
                'id_barang' => $product->id, 
                'qty' => $request->qty,
                'kategori' => 1,
                'keterangan' => $request->permintaan_id,
                'created_by' => Auth::user()->username
            ]);
            $product->increment('qty_barang', $qty);
            return response()->json(
                ['message' => 'Stok berhasil ditambahkan',
                'item_name' => $product->nama_barang]
            );
        }
        return response()->json(['message' => 'Barang tidak ditemukan'], 404);
    }
}