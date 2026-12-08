<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\User;
use Auth;
use App\Model\Tb_permintaan;
use App\Model\Tb_stok;
use App\Model\List_permintaan;
use App\Model\List_pengambilan;
use App\Model\Log_barang;
use Carbon\Carbon;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Hash;
use Excel;
use Illuminate\Support\Facades\DB;
//SKU
use App\Model\TbPermintaanNew;
use App\Model\TbListPermintaanNew;
use App\Model\TbPengambilanNew;
use App\Model\TbListPengambilanNew;
use App\Model\TbStokPabrik;

class ActionController extends Controller
{

    public function __construct()
    {
        $this->middleware('auth');
    }
    
    public function reset_pass($id)
    {
        $update = User::findorfail($id)->update([
            'password' => bcrypt(12345678)
        ]);
        if($update){
            log_action(Auth::user()->username, text_log());
            return Redirect::route('pengguna.index')->with(['message' => 'berhasil..! di reset !','alert-type' => 'success']);
        }else{
            return Redirect::back()->with(['message' => 'gagal..! di reset !','alert-type' => 'error']);
        }
    }

    public function ubah_pass(Request $request)
    {
        if (!(Hash::check($request->get('old_password'), Auth::user()->password))) {
            // The passwords matches
            return Redirect::back()->with(['message' => 'Your current password does not matches !','alert-type' => 'error']);
        }

        if(strcmp($request->get('old_password'), $request->get('new_password')) == 0){
            //Current password and new password are same
            return Redirect::back()->with(['message' => 'New Password cannot be same !','alert-type' => 'error']);
        }
        if($request->get('new_password') != $request->get('re_password')){
            
            return Redirect::back()->with(['message' => 'New password does not matches with Retype-Password !','alert-type' => 'error']);
        }
        $id =Auth::user()->id;
        $update = User::findorfail($id)->update([
            'password' => bcrypt($request['new_password'])
        ]);
        if($update){
            log_action(Auth::user()->username, text_log());
            return Redirect::back()->with(['message' => 'password berhasil..! di ubah !','alert-type' => 'success']);
        }else{
            return Redirect::back()->with(['message' => 'password gagal..! di ubah !','alert-type' => 'error']);
        }
    }

    public function data_permintaan()
    {
        $datas = Tb_permintaan::with('get_list')->wherebetween('status',[2,3])->latest('created_at')->paginate(20);
        return view('inbound.index', compact('datas'));
    }

    public function data_inbound()
    {
        if(Auth::user()->akses =='root'){
            $datas = List_permintaan::whereHas('get_parent', function($q){
                $q->where('status', 2);
            })->latest('id')->paginate(20);
        }else{
            $datas = List_permintaan::whereHas('get_parent', function($q){
                $q->where('lok_area', Auth::user()->akses)->where('status', 2);
            })->latest('id')->paginate(20);
        }
        return view('inbound.index', compact('datas'));
    } 
    
    public function cari_inbound(Request $request)
    {
        $cari = $request['q'];
        if(Auth::user()->akses =='root'){
            $datas = List_permintaan::whereHas('get_parent', function($q) use ($cari){
                $q->where('no_permintaan', 'like',  "%".$cari."%");
            })->latest('id')->paginate(20);
        }else{
            $datas = List_permintaan::whereHas('get_parent', function($q) use ($cari){
                $q->where('lok_area', Auth::user()->akses)->where('no_permintaan', 'like',  "%".$cari."%");
            })->latest('id')->paginate(20);
        }
        log_action(Auth::user()->username, text_log());
        $datas->appends($request->only('q'));
        return view('inbound.index', compact('datas'));
    }

    public function data_outbound()
    {
        if(Auth::user()->akses =='root'){
            $datas = List_pengambilan::with('get_parent')->latest('id')->paginate(20);
        }elseif(Auth::user()->role =='user'){
            $datas = List_pengambilan::whereHas('get_parent', function($q){
                $q->where('lok_area', Auth::user()->akses)->where('diminta_oleh', Auth::user()->name);
            })->latest('id')->paginate(20);
        }else{
            $datas = List_pengambilan::whereHas('get_parent', function($q){
                $q->where('lok_area', Auth::user()->akses);
            })->latest('id')->paginate(20);
        }
        return view('outbound.index', compact('datas'));
    }

    public function cari_outbound(Request $request)
    {
        $cari = $request['q'];
        if(Auth::user()->akses =='root'){
            $datas = List_pengambilan::whereHas('get_parent', function($q) use ($cari){
                $q->where('no_pengambilan', 'like',  "%".$cari."%");;
            })->latest('id')->paginate(20);
        }else{
            $datas = List_pengambilan::whereHas('get_parent', function($q) use ($cari){
                $q->where('lok_area', Auth::user()->akses)->where('no_pengambilan', 'like',  "%".$cari."%");;
            })->latest('id')->paginate(20);
        }
        log_action(Auth::user()->username, text_log());
        $datas->appends($request->only('q'));
        return view('outbound.index', compact('datas'));
    }

    public function inbound($id)
    {
        $data = Tb_permintaan::with('get_list')->findorfail($id);
        return view('inbound.edit', compact('data'));
    }

    public function inbound_post(Request $request, $id)
    {
        $update_list = List_permintaan::find($id)->update([
            'qty_terima' => $request['inbound']
        ]);
        if($update_list){
            log_action(Auth::user()->username, text_log());
            $this->update_inbound($request['id_brg'], $request['inbound']);
            action_in_out($request['id_brg'], $request['no_ref'], $request['inbound'], 'IN');
            return Redirect::back()->with(['message' => 'berhasil..! item ini telah inbound !','alert-type' => 'success']);
        }else{
            return Redirect::back()->with(['message' => 'gagal..! terjadi kesalahan !','alert-type' => 'error']);

        }
    }

    public function tolak_list($id)
    {
        $tolak = List_permintaan::find($id)->update([
            'acc' => false
        ]);
        if($tolak){
            log_action(Auth::user()->username, text_log());
            return Redirect::back()->with(['message' => 'berhasil..! item ini ditolak !','alert-type' => 'success']);
        }else{
            return Redirect::back()->with(['message' => 'gagal..! terjadi kesalahan !','alert-type' => 'error']);
        }
    }

    public function closed_list($id)
    {
        $closed = List_permintaan::find($id)->update([
            'closed' => true
        ]);
        if($closed){
            log_action(Auth::user()->username, text_log());
            return Redirect::back()->with(['message' => 'berhasil..! item ini di closed !','alert-type' => 'success']);
        }else{
            return Redirect::back()->with(['message' => 'gagal..! terjadi kesalahan !','alert-type' => 'error']);
        }
    }

    public function update_inbound($id_brg, $jum_item)
    {
        $update = Tb_stok::find($id_brg);
        $jum_stok = $update->qty_barang;
        $jum_inbound = $jum_stok + $jum_item;
        $update->update([ 'qty_barang' => $jum_inbound ]);
    }

    public function history_in_out()
    {
        return view('log_action.history_in_out');
    }

    public function downloadExcel(Request $request)
	{
        // dd($request);
        $q = str_replace(" ", "", $request['tgl']);
        $ar_q = explode("-", $q);
        $start = Carbon::createFromFormat('Y-m-d', $request['tanggal_mulai'])->startOfDay();
        $end = Carbon::createFromFormat('Y-m-d', $request['tanggal_selesai'])->endOfDay();
        // $data = DB::table('log_barangs')
        // ->join('tb_pengambilans','tb_pengambilans.no_pengambilan','=','log_barangs.no_ref')
        // ->select('log_barangs.no_ref','log_barangs.log','log_barangs.qty', 'tb_pengambilans.tgl_pengambilan', 'tb_pengambilans.diminta_oleh', 'tb_pengambilans.departemen')
        // ->whereBetween('log_barangs.created_at',[$start,$end])
        // ->get();
        $data = DB::table('log_barangs')
        ->join('tb_stoks','tb_stoks.id','=','log_barangs.id_barang')
        ->join('satuans','satuans.id','=','tb_stoks.satuan')
        ->leftjoin('tb_pengambilans','tb_pengambilans.no_pengambilan','=','log_barangs.no_ref')
        ->leftjoin('tb_permintaans','tb_permintaans.no_permintaan','=','log_barangs.no_ref')
        ->select('tb_stoks.nama_barang', 'tb_stoks.kd_barang','tb_stoks.jenis_barang','log_barangs.no_ref','log_barangs.log','log_barangs.qty', 'satuans.nama_satuan', 'tb_pengambilans.tgl_pengambilan', 'tb_permintaans.tgl_permintaan', 'tb_permintaans.diminta_oleh as nama_request', 'tb_permintaans.departemen as dept_request', 'tb_pengambilans.diminta_oleh as nama_pengambil', 'tb_pengambilans.departemen as dept_ambil', 'tb_pengambilans.keterangan as note_pengambilan', 'tb_permintaans.keterangan as note_permintaan')
        ->whereBetween('log_barangs.created_at',[$start,$end]);
        if(Auth::user()->akses =='root'){
            $data = $data->get();
        }else{
            $data = $data->where('tb_stoks.kd_area', Auth::user()->akses)->get();
        }
        $data = json_decode(json_encode($data), true);
		return Excel::create('Laporan(IN_OUT)'.$q, function($excel) use ($data) {
			$excel->sheet('DATA', function($sheet) use ($data)
	        {
				$sheet->fromArray($data);
	        });
		})->download("xlsx");
	}

    public function downloadStok(Request $request)
	{
        // dd($request);
        $data = DB::table('tb_stoks')
        ->join('satuans','satuans.id','=','tb_stoks.satuan')
        ->select('tb_stoks.nama_barang', 'tb_stoks.kd_barang', 'tb_stoks.jenis_barang', 'tb_stoks.qty_barang', 'satuans.nama_satuan');
        if(Auth::user()->akses =='root'){
            $data = $data->get();
        }else{
            $data = $data->where('tb_stoks.kd_area', Auth::user()->akses)->get();
        }
        $data = json_decode(json_encode($data), true);
		return Excel::create('Stok_Barang-'.tglIndo(date('Y-m-d')), function($excel) use ($data) {
			$excel->sheet('DATA', function($sheet) use ($data)
	        {
				$sheet->fromArray($data);
	        });
		})->download("xlsx");
	}

    // SKU
    public function data_inbound_new()
    {
        if(Auth::user()->akses =='root'){
            $datas = TbListPermintaanNew::whereHas('get_parent', function($q){
                $q->where('status', 2);
            })->latest('id')->paginate(20);
        }else{
            $datas = TbListPermintaanNew::whereHas('get_parent', function($q){
                $q->where('lok_area', Auth::user()->akses)->where('status', 2);
            })->latest('id')->paginate(20);
        }
        return view('inbound_new.index', compact('datas'));
    } 

    public function inbound_new($id)
    {
        $data = TbPermintaanNew::with('get_list')->findorfail($id);
        return view('inbound.edit', compact('data'));
    }

    public function inbound_post_new(Request $request, $id)
    {
        $update_list = TbListPermintaanNew::find($id)->update([
            'qty_terima' => $request['inbound']
        ]);
        if($update_list){
            // log_action(Auth::user()->username, text_log());
            $this->update_inbound_new($request['id_brg'], $request['inbound']);
            action_in_out_new($request['id_brg'], $request['no_ref'], $request['inbound'], 'IN');
            return Redirect::back()->with(['message' => 'berhasil..! item ini telah inbound !','alert-type' => 'success']);
        }else{
            return Redirect::back()->with(['message' => 'gagal..! terjadi kesalahan !','alert-type' => 'error']);

        }
    }

    public function tolak_list_new($id)
    {
        $tolak = TbListPermintaanNew::find($id)->update([
            'acc' => false
        ]);
        if($tolak){
            // log_action(Auth::user()->username, text_log());
            return Redirect::back()->with(['message' => 'berhasil..! item ini ditolak !','alert-type' => 'success']);
        }else{
            return Redirect::back()->with(['message' => 'gagal..! terjadi kesalahan !','alert-type' => 'error']);
        }
    }

    public function closed_list_new($id)
    {
        $closed = TbListPermintaanNew::find($id)->update([
            'closed' => true
        ]);
        if($closed){
            // log_action(Auth::user()->username, text_log());
            return Redirect::back()->with(['message' => 'berhasil..! item ini di closed !','alert-type' => 'success']);
        }else{
            return Redirect::back()->with(['message' => 'gagal..! terjadi kesalahan !','alert-type' => 'error']);
        }
    }

    public function update_inbound_new($id_brg, $jum_item)
    {
        $update = TbStokPabrik::find($id_brg);
        $jum_stok = $update->qty_barang;
        $jum_inbound = $jum_stok + $jum_item;
        $update->update([ 'qty_barang' => $jum_inbound ]);
    }

    public function data_outbound_new()
    {
        if(Auth::user()->akses =='root'){
            $datas = TbListPengambilanNew::whereHas('get_parent', function($q){
                $q->where('status', 1);
            })->latest('id')->paginate(20);
        }else{
             $datas = TbListPengambilanNew::whereHas('get_parent', function($q){
                $q->where('lok_area', Auth::user()->akses)->where('status', 1);
            })->latest('id')->paginate(20);
        }
        return view('outbound_new.index', compact('datas'));
    }

    public function cari_outbound_new(Request $request)
    {
        $cari = $request['q'];
        if(Auth::user()->akses =='root'){
            $datas = TbListPengambilanNew::whereHas('get_parent', function($q) use ($cari){
                $q->where('no_pengambilan', 'like',  "%".$cari."%");;
            })->latest('id')->paginate(20);
        }else{
            $datas = TbListPengambilanNew::whereHas('get_parent', function($q) use ($cari){
                $q->where('lok_area', Auth::user()->akses)->where('no_pengambilan', 'like',  "%".$cari."%");;
            })->latest('id')->paginate(20);
        }
        // log_action(Auth::user()->username, text_log());
        $datas->appends($request->only('q'));
        return view('outbound_new.index', compact('datas'));
    }

    
}
