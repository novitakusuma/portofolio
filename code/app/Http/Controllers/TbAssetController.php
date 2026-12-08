<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Auth;
use App\Model\TbSatuanNew;
use App\Model\Klasifikasi1;
use App\Model\Klasifikasi2;
use App\Model\Klasifikasi3;
use App\Model\Tb_stok;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Redirect;

class TbAssetController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        $datas = Tb_stok::select(
                    'klasifikasi3s.name',
                    'tb_stoks.*',
                    DB::raw('detail.total_asset'),
                    DB::raw('CONCAT(klasifikasi1s.code, klasifikasi2s.code, klasifikasi3s.code) AS kode_item')
                )
                ->leftJoin(DB::raw('(
                    SELECT id_barang, COUNT(id) as total_asset
                    FROM tb_detail_stoks
                    GROUP BY id_barang
                ) as detail'), function ($join) {
                    $join->on('tb_stoks.id', '=', 'detail.id_barang');
                })
                ->join('klasifikasi3s', 'tb_stoks.id_kla_3', '=', 'klasifikasi3s.id')
                ->join('klasifikasi2s', 'klasifikasi3s.join_kla2', '=', 'klasifikasi2s.id')
                ->join('klasifikasi1s', 'klasifikasi2s.join_kla1', '=', 'klasifikasi1s.id')
                ->where('tb_stoks.kd_area', Auth::user()->akses)
                ->where('tb_stoks.del_stat', 0)
                ->paginate(10);

        $items = Klasifikasi3::select(
                    'klasifikasi3s.id',
                    'klasifikasi3s.name',
                    'klasifikasi1s.code as code1',
                    'klasifikasi2s.code as code2',
                    'klasifikasi3s.code as code3',

                    DB::raw("CONCAT(klasifikasi1s.code,klasifikasi2s.code,klasifikasi3s.code) as kode_item"),

                    DB::raw("
                        CONCAT(
                            'ASSET',
                            DATE_FORMAT(CURDATE(),'%y'),
                            '-',
                            CONCAT(klasifikasi1s.code,klasifikasi2s.code,klasifikasi3s.code),
                            '-',
                            LPAD(
                                COALESCE(
                                    MAX(
                                        CASE
                                            WHEN SUBSTRING_INDEX(tb_detail_stoks.nomor_asset,'-',2) =
                                            CONCAT(
                                                'ASSET',
                                                DATE_FORMAT(CURDATE(),'%y'),
                                                '-',
                                                CONCAT(klasifikasi1s.code,klasifikasi2s.code,klasifikasi3s.code)
                                            )
                                            THEN CAST(SUBSTRING_INDEX(tb_detail_stoks.nomor_asset,'-',-1) AS UNSIGNED)
                                        END
                                    ),0
                                ) + 1,
                            4,'0')
                        ) as next_nomor_asset
                    ")
                )
                ->join('klasifikasi2s','klasifikasi3s.join_kla2','=','klasifikasi2s.id')
                ->join('klasifikasi1s','klasifikasi2s.join_kla1','=','klasifikasi1s.id')
                ->leftJoin('tb_stoks','tb_stoks.id_kla_3','=','klasifikasi3s.id')
                ->leftJoin('tb_detail_stoks','tb_detail_stoks.id_barang','=','tb_stoks.id')
                ->groupBy(
                    'klasifikasi3s.id',
                    'klasifikasi3s.name',
                    'klasifikasi1s.code',
                    'klasifikasi2s.code',
                    'klasifikasi3s.code'
                )
                ->get();
        $satuan = TbSatuanNew::all(); 
        return view('asset.stok_asset.index', compact('datas', 'satuan', 'items'));
    }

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
        $kode_line = Lines::with('division')->get();
        return view('stok.create', compact('satuan','masa_pakai','items','klasifikasi_satu','klasifikasi_dua','kode_line'));
    }

    public function store(Request $request)
    {
        
    }

    public function update(Request $request, $id)
    {
        
    }

    public function destroy($id)
    {
        
    }

    public function cari_stok(Request $request)
    {
        
    }

    public function show($id)
    {
        
    }

    public function edit($id)
    {
        
    }

    public function cetak_barcode($kode)
    {
        $barang = Tb_stok::where('kode_item', $kode)->firstOrFail();        
        return view('stok.barcode_print', compact('barang'));
    }
}
