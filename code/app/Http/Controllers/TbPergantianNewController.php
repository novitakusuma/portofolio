<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Auth;
use App\Model\TbPergantianNew;
use App\Model\TbListPergantianNew;
use App\Model\TbStokPabrik;
use App\Model\TbSatuanNew;
use App\Model\Klasifikasi1;
use App\Model\Klasifikasi2;
use App\Model\Klasifikasi3;
use App\Model\Lines;
use App\Model\Ppic;
use App\Model\Sku;
use Carbon\Carbon;
use Illuminate\Support\Facades\Redirect;
use PDF;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Response;
use DataTables;

class TbPergantianNewController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        $datas = TbPergantianNew::with('get_list')->where('status', '<', 4)->where('lok_area', Auth::user()->akses)->latest('created_at')->paginate(20);
        $brg = TbStokPabrik::with('get_sat')->where('del_stat', 0)->where('kd_area', Auth::user()->akses)->get();
        return view('pergantian_new.index', compact('datas', 'brg'));
    }

    public function create()
    {
        $skus = Sku::where('no_ref', 'like', '%' . Auth::user()->akses . '%')->get();
        $kode_line = Lines::all();
        $ppic = Ppic::all();
        // dd($skus);
        return view('pergantian_new.create', compact('skus','kode_line','ppic')); 
    }

    public function store(Request $request)
    {
        $kode_item = $request['id_sku'];
        $insert = TbPergantianNew::create([
            'no_pergantian' => $this->auto_num(),
            'tgl_pergantian' => $request['tgl_pergantian'],
            'dibuat_oleh' => strtoupper($request['dibuat_oleh']),
            'lok_area' => Auth::user()->akses,
            'status' => 0,
            'keterangan' => strtoupper($request['keterangan'])
        ]);
        // log_action(Auth::user()->username, text_log());
        if($insert){
            foreach($kode_item as $i => $list){
                if(!empty($request->file('gambar')[$i])) {
                    $pic = $request->file('gambar')[$i];
                    $etc = $pic->getClientOriginalExtension();
                    $fileName = $this->RandomStr().'.'.$etc; 
                    $file_dest = 'images/pergantian/';
                    $upload = $pic->move('images/pergantian',$fileName);
                    $fileName = $file_dest.$fileName;
                }else{
                    $fileName = null;
                }
                TbListPergantianNew::create([
                    'join_id'               => $insert->id,
                    'id_barang_sku'         => $list,
                    'keterangan_kondisi'    => $request['keterangan_kondisi'][$i],
                    'foto_kondisi'          => $fileName
                ]);
                // log_action(Auth::user()->username, text_log());
            }
            return Redirect::route('pergantian_new.index')->with(['message' => 'berhasil..! di buat !','alert-type' => 'success']);
        }else{
           return Redirect::back()->with(['message' => 'gagal..! di buat !','alert-type' => 'error']);
        }
    }

    public function show($id)
    {
        $data = TbPergantianNew::with('get_list')->findorfail($id);
        return view('pergantian_new.show', compact('data'));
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
        $q = TbPergantianNew::where('tgl_pergantian', 'like', '%'.date('Y').'%')->where('lok_area', Auth::user()->akses)->latest('created_at')->first();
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
            return "PGT-".Auth::user()->akses."/I/".$tahun;
            break;
        case 2:
            return "PGT-".Auth::user()->akses."/II/".$tahun;
            break;
        case 3:
            return "PGT-".Auth::user()->akses."/III/".$tahun;
            break;
        case 4:
            return "PGT-".Auth::user()->akses."/IV/".$tahun;
            break;
        case 5:
            return "PGT-".Auth::user()->akses."/V/".$tahun;
            break;
        case 6:
            return "PGT-".Auth::user()->akses."/VI/".$tahun;
            break;
        case 7:
            return "PGT-".Auth::user()->akses."/VII/".$tahun;
            break;
        case 8:
            return "PGT-".Auth::user()->akses."/VIII/".$tahun;
            break;
        case 9:
            return "PGT-".Auth::user()->akses."/IX/".$tahun;
            break;
        case 10:
            return "PGT-".Auth::user()->akses."/X/".$tahun;
            break;
        case 11:
            return "PGT-".Auth::user()->akses."/XI/".$tahun;
            break;
        case 12:
            return "PGT-".Auth::user()->akses."/XII/".$tahun;
            break;
        }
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
