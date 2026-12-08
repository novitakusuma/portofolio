<?php
 
use Carbon\Carbon;
use App\Model\Log_history;
use App\Model\Log_barang;
use App\Model\Lokasi;
use App\Model\Status_permintaan;
use App\Model\List_permintaan;
use App\Model\List_pengambilan;
use App\Model\Tb_stok;
use App\Model\Satuan;
use Illuminate\Support\Facades\DB;
//sku
use App\Model\TbStokPabrik;
use App\Model\TbListPermintaanNew;
use App\Model\TbListPengambilanNew;
use App\Model\Log_barang_new;

// Enable Log Query //
$query = DB::enableQueryLog();
 
function tglIndo($tgl)
{
    $tgl = new Carbon($tgl);
    setlocale(LC_ALL, 'IND');
    return $tgl->formatLocalized('%d %B %Y');
}

function text_log()
{
    // log history //
    $query = DB::getQueryLog();
    $query = end($query);
    $result = $query['query'].implode($query['bindings'], ', ');
    return $result;
}

function log_action($usrname, $action){
    Log_history::Create([
        'created_by' => $usrname,
        'action' => $action
    ]);
}

function action_in_out($id_brg, $no_ref, $qty, $in_out){
    Log_barang::Create([
        'id_barang' => $id_brg,
        'no_ref' => $no_ref,
        'qty' => $qty,
        'log' => $in_out,
    ]);
}



function tgl_in_out($id_brg, $no_ref, $in_out='IN'){
    $result = '-';
    $query = Log_barang::where('id_barang', $id_brg)
                ->where('no_ref', $no_ref)
                ->where('log', $in_out)->first();
    if($query){
        $result = tglIndo($query->created_at);
    }
    return $result;
}

function nm_akses($param)
{
    $query = Lokasi::where('kd_lokasi', $param)->first();
    if($query){
        return $query->nm_lokasi;
    }else{
        return 'root';
    }
}

function call_stat_perm($param)
{
    $query = Status_permintaan::findorfail($param);
    if($query){
        return $query->status;
    }else{
        return '-';
    }
}

function call_brg_perm($param)
{
    $query = List_permintaan::where('id_join', $param)->get();
    if($query->count() > 0){
        foreach ($query as $key => $val) {
            $no = $key+1;
            $result[] = $no.". ".$val->nama_item."(".$val->qty_permintaan." ".$val->sat_item.")";
        }
        $text = implode("<br>",$result);
        return $text;
    }else{
        return '-';
    }
}

function call_brg_peng($param)
{
    $query = List_pengambilan::where('join_id', $param)->get();
    if($query->count() > 0){
        foreach ($query as $key => $val) {
            $no = $key+1;
            $result[] = $no.". ".$val->nama_item."(".$val->qty_pengambilan." ".$val->sat_item.")";
        }
        $text = implode("<br>",$result);
        return $text;
    }else{
        return '-';
    }
}

function get_brg($param)
{
    $query = Tb_stok::find($param);
    if($query){
        return $query;
    }else{
        return null;
    }
}

function nm_brg($param)
{
    $query = Tb_stok::find($param);
    if($query){
        return $query->nama_barang;
    }else{
        return null;
    }
}

function get_sat($param)
{
    $query = Satuan::find($param);
    if($query){
        return $query->nama_satuan;
    }else{
        return null;
    }
}

function TokenUser($length = 40) {
    $characters = '0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ';
    $charactersLength = strlen($characters);
    $randomString = '';
    for ($i = 0; $i < $length; $i++) {
        $randomString .= $characters[rand(0, $charactersLength - 1)];
    }
    return $randomString;
}

//sku
function call_brg_perm_new($param)
{
    $query = TbListPermintaanNew::where('id_join', $param)->get();
    if($query->count() > 0){
        foreach ($query as $key => $val) {
            $no = $key+1;
            $result[] = $no.". ".$val->nama_item."(".$val->qty_permintaan." ".$val->sat_item.")";
        }
        $text = implode("<br>",$result);
        return $text;
    }else{
        return '-';
    }
}

function nm_brg_new($param)
{
    $query = TbStokPabrik::with('get_nama_barang')->find($param);
    if($query){
        return $query->get_nama_barang->name;
    }else{
        return null;
    }
}

function call_brg_peng_new($param)
{
    $query = TbListPengambilanNew::with('get_brg')->with('get_brg.get_nama_barang')->where('join_id', $param)->get();
    if($query->count() > 0){
        foreach ($query as $key => $val) {
            $no = $key+1;
            $result[] = $no.". ".$val->get_brg->get_nama_barang->name." (".$val->qty_pengambilan." ".$val->get_brg->get_sat->nama_satuan.")";
        }
        $text = implode("<br>",$result);
        return $text;
    }else{
        return '-';
    }
}

function get_brg_new($param)
{
    $query = TbStokPabrik::with('get_nama_barang')->with('get_nama_barang.get_klasifikasi2')->with('get_nama_barang.get_klasifikasi2.get_klasifikasi1')->with('get_sat')->find($param);
    if($query){
        return $query;
    }else{
        return null;
    }
}

function action_in_out_new($id_brg, $no_ref, $qty, $in_out){
    Log_barang_new::Create([
        'id_barang' => $id_brg,
        'no_ref' => $no_ref,
        'qty' => $qty,
        'log' => $in_out,
    ]);
}

function tgl_in_out_new($id_brg, $no_ref, $in_out='IN'){
    $result = '-';
    $query = Log_barang_new::where('id_barang', $id_brg)
                ->where('no_ref', $no_ref)
                ->where('log', $in_out)->first();
    if($query){
        $result = tglIndo($query->created_at);
    }
    return $result;
}