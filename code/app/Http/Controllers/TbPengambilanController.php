<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Auth;
use App\Model\Tb_pengambilan;
use App\Model\List_pengambilan;
use App\Model\Tb_stok;
use App\Model\Satuan;
use App\Model\Lines;
use App\Model\Sku;
use Carbon\Carbon;
use App\Model\Log_barang;
use Illuminate\Support\Facades\Redirect;
use PDF;

class TbPengambilanController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */

    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        if(Auth::user()->role == "user"){
            $datas = Tb_pengambilan::with('get_list')->where('status', '<', 4)->where('diminta_oleh','=',Auth::user()->name)->latest('created_at')->paginate(20);
        }else{
            $datas = Tb_pengambilan::with('get_list')->where('status', '<', 4)->latest('created_at')->paginate(20);
        }
        $brg = Tb_stok::with('get_sat')->where('del_stat', 0)->get();
        return view('pengambilan.index', compact('datas', 'brg'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $brg = Tb_stok::with('get_sat')->where('del_stat', 0)->where('kd_area','=',Auth::user()->akses)->orderBy('nama_barang')->get();
        $kode_line = Lines::all();
        return view('pengambilan.create', compact('brg','kode_line')); 
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $id_barang = $request['id_barang'];
        if(Auth::user()->role == "user"){
            $diminta_oleh = Auth::user()->name;
            $kode_line = strtoupper($request['kode_line']);
        }else{
            $diminta_oleh = strtoupper($request['diminta_oleh']);
            $kode_line = null;
        }
        $insert = Tb_pengambilan::create([
            'no_pengambilan' => $this->auto_num(),
            'tgl_pengambilan' => $request['tgl_pengambilan'],
            'dibuat_oleh' => strtoupper($request['dibuat_oleh']),
            'diminta_oleh' => $diminta_oleh,
            'departemen' => strtoupper($request['departemen']),
            'lok_area' => Auth::user()->akses,
            'keterangan' => strtoupper($request['keterangan']),
            'id_line' => $kode_line,
        ]);
        log_action(Auth::user()->username, text_log());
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
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $data = Tb_pengambilan::with('get_list')->findorfail($id);
        // dd($data);
        return view('pengambilan.show', compact('data'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $data = Tb_pengambilan::with('get_list')->findorfail($id);
        $brg = Tb_stok::with('get_sat')->where('del_stat', 0)->where('kd_area','=',Auth::user()->akses)->orderBy('nama_barang')->get();
        return view('pengambilan.edit', compact('data', 'brg'));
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
        $id_list = $request['id_list'];
        $jum_id = count($request['id_list']);
        $jum_nm = count($request['id_barang']);
        $end = $jum_nm - 1;
        if(Auth::user()->role == "user"){
            $diminta_oleh = Auth::user()->name;
            $kode_line = strtoupper($request['kode_line']);
        }else{
            $diminta_oleh = strtoupper($request['diminta_oleh']);
            $kode_line = null;
        }

        $update = Tb_pengambilan::find($id)->update([
            'tgl_pengambilan' => $request['tgl_pengambilan'],
            'diminta_oleh' => $diminta_oleh,
            'id_line' => $kode_line,
            'departemen' => strtoupper($request['departemen']),
            'keterangan' => strtoupper($request['keterangan']),
        ]);
        if($update){
            log_action(Auth::user()->username, text_log());
            for ($x = 0; $x <= $end; $x++) {
                $no = $x + 1;
                if($no <= $jum_id){
                    $update = List_pengambilan::find($request['id_list'][$x])
                    ->update([
                        'id_barang' => $request['id_barang'][$x],
                        'qty_pengambilan'  => $request['qty'][$x],
                        'nama_item'    => $this->nm_item($request['id_barang'][$x]),
                        'sat_item'    => $request['satuan'][$x]
                    ]);
                }elseif($no > $jum_id){
                    $insert = List_pengambilan::create([
                        'join_id'   => $id,
                        'id_barang' => $request['id_barang'][$x],
                        'qty_pengambilan'  => $request['qty'][$x],
                        'qty_terima'    => 0,
                        'nama_item'    => $this->nm_item($request['id_barang'][$x]),
                        'sat_item'    => $request['satuan'][$x],
                        'acc'   =>  true
                    ]);
                }
                log_action(Auth::user()->username, text_log());
            }
            return Redirect::route('pengambilan.index')->with(['message' => 'berhasil..! di buat !','alert-type' => 'success']);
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
        $delete = Tb_pengambilan::findorfail($id)->update([
            'status' => 4
        ]);
        if($delete){
            log_action(Auth::user()->username, text_log());
            return Redirect::back()->with(['message' => 'berhasil..! dihapus !','alert-type' => 'success']);
        }else{
            return Redirect::back()->with(['message' => 'gagal..! dihapus !','alert-type' => 'error']);
        }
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

    private function autotgl()
    {
    $bln = date('n');
    $tahun = date ('Y');
    switch ($bln){
        case 1: 
            return "PEN-".Auth::user()->akses."/I/".$tahun;
            break;
        case 2:
            return "PEN-".Auth::user()->akses."/II/".$tahun;
            break;
        case 3:
            return "PEN-".Auth::user()->akses."/III/".$tahun;
            break;
        case 4:
            return "PEN-".Auth::user()->akses."/IV/".$tahun;
            break;
        case 5:
            return "PEN-".Auth::user()->akses."/V/".$tahun;
            break;
        case 6:
            return "PEN-".Auth::user()->akses."/VI/".$tahun;
            break;
        case 7:
            return "PEN-".Auth::user()->akses."/VII/".$tahun;
            break;
        case 8:
            return "PEN-".Auth::user()->akses."/VIII/".$tahun;
            break;
        case 9:
            return "PEN-".Auth::user()->akses."/IX/".$tahun;
            break;
        case 10:
            return "PEN-".Auth::user()->akses."/X/".$tahun;
            break;
        case 11:
            return "PEN-".Auth::user()->akses."/XI/".$tahun;
            break;
        case 12:
            return "PEN-".Auth::user()->akses."/XII/".$tahun;
            break;
        }
    }

    public function v_pengambilan($id)
    {
        $data = Tb_pengambilan::with('get_list')->findorfail($id);
        return view('cetak.pengambilan', compact('data'));
    }

    public function cetak($id)
    {
        //$customPaper = array(0,0,567.00,350.80);
        $data = Tb_pengambilan::with('get_list')->with('get_line')->with('get_list.get_brg')->findorfail($id);
        $cek_log = $this->cek_outbound($data->no_pengambilan);
        // dd($cek_log);
        $pdf = PDF::loadView('cetak.pengambilan', compact('data'));
        // $pdf = PDF::loadView('cetak.pengambilan', compact('data'))->setPaper($customPaper);
        if($pdf){
            if(!$cek_log){
                foreach($data->get_list as $loop){
                    $this->update_outbound($loop['id_barang'], $loop['qty_pengambilan']);
                    action_in_out($loop['id_barang'], $data['no_pengambilan'], $loop['qty_pengambilan'], 'OUT');
                    
                    if(Auth::user()->akses == "P"){
                        if($loop->get_brg->masa_pakai != 4){
                            for($i = 1; $i <= $loop['qty_pengambilan']; $i++){
                                $line = Lines::find($data->id_line);
                                $lastItem = Sku::where('id_barang', $loop['id_barang'])
                                            ->orderBy('no_urut','desc')
                                            ->first();
                                $nextUrut = $lastItem ? str_pad((int)$lastItem->no_urut + 1, 3, '0', STR_PAD_LEFT) : '001';
                                $kode_sku = $data->get_line->code."-".$loop->get_brg->kode_item."-".$nextUrut;
                                $insert = Sku::create([
                                    'id_line' => $data->id_line,
                                    'no_ref' => $data->id,
                                    'id_barang' => $loop['id_barang'],
                                    'no_urut' => $nextUrut,
                                    'kode_sku' => $kode_sku,
                                    'tanggal_pengambilan' => Carbon::now(),
                                    'created_by' => Auth::user()->name
                                ]);
                            }
                        }
                    }
                }
            }
            Tb_pengambilan::find($id)->update([
                'status'    => false
            ]);
        }
        log_action(Auth::user()->username, text_log());
        return $pdf->stream();
        // return $pdf->download($data->no_pengambilan.'.pdf');
        // return View('cetak.pengambilan', compact('data'));
    }

    public function update_outbound($id_brg, $jum_item)
    {
        $update = Tb_stok::find($id_brg);
        $jum_stok = $update->qty_barang;
        $jum_inbound = $jum_stok - $jum_item;
        $update->update([ 'qty_barang' => $jum_inbound ]);
    }

    public function item_list_edit($id)
    {
        $data = Tb_pengambilan::find($id);
        $datas = List_pengambilan::with('get_brg')->where('id_join', $data->id)->get();
        return Datatables::of($datas)->addColumn('action', function ($datas) {
            return '<a href="#" class="btn btn-xs btn-danger delete" id="'.$datas->id.'"><i class="glyphicon glyphicon-remove"></i> Delete</a>';
        })->make(true);
    }

    public function del_list_peng($id)
    {
        $delete = List_pengambilan::find($id)->delete();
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

    public function data_pengambilan($param)
    {
        $data = List_pengambilan::findorfail($param);
        return $data;
    }
    
    public function cari_pengambilan(Request $request)
    {
        $text = $request['q'];
        $datas = Tb_pengambilan::with('get_list')->where('no_pengambilan', 'like', '%'.$text.'%')->latest('created_at')->paginate(20);
        if($datas->count() == 0)
        {
            $datas = Tb_pengambilan::whereHas('get_list', function ($query) use($text)
            {
                 $query->where('nama_item', 'like', '%'.$text.'%');
            })->latest('created_at')->paginate(20);
        }
        $datas->appends($request->only('q'));
        log_action(Auth::user()->username, text_log());
        $brg = Tb_stok::with('get_sat')->get();
        return view('pengambilan.index', compact('datas', 'brg'));
    }

    public function cek_outbound($param)
    {
        $query = Log_barang::where('no_ref', $param)->first();
        if($query){
            return true;
        }else{
            return false;
        }
    }  
}
