<?php

namespace App\Http\Controllers\Api;

use App\Model\List_permintaan;
use App\Model\Tb_permintaan;
use Carbon\Carbon;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class PermintaanController extends Controller
{
    public function index(){

        $startDate = Carbon::now()->subDays(15)->format('Y-m-d');
        $endDate = Carbon::now()->format('Y-m-d');

        $datas = Tb_permintaan::with('get_list')
            ->where('status', '<', 4)
            ->whereDate('created_at','>=',$startDate)
            ->whereDate('created_at','<=',$endDate)
            ->orderBy('lok_area','desc')
            ->orderBy('approved','asc')
            ->orderBy('status','asc')
            ->latest('created_at')
            
            ->get();
        return response($datas->toJson(JSON_PRETTY_PRINT), 201); 
    }

    public function store(Request $request){
        // dd($request->all());
        // dd($request->items[0]['image']);


        $num = $this->auto_num();
        $tanggal_permintaan = Carbon::parse($request['tanggal_permintaan']);

        
        $insert = Tb_permintaan::create([
            'no_permintaan' => $num,
            'tgl_permintaan' => $tanggal_permintaan->format('Y/m/d'),
            'dibuat_oleh' => strtoupper($request['nama_pembuat']),
            'diminta_oleh' => strtoupper($request['nama_peminta']),
            'departemen' => strtoupper($request['department']),
            'lok_area' => 'P',
            'keterangan' => strtoupper($request['keterangan']),
            'urgensi' => $request['urgensi'],
            'jenis_kat' => $request['jenis_kat']
        ]);
        if(!$insert){
            $response = ['messages' => 'submit request gagal'];
            return response()->json($response,401);
        }
        log_action($request['nama_pembuat'], text_log());

        for($i = 0;$i<count($request->input('items'));$i++)
        {
            //dd($request->items[$i]['image']); //* dah bisa ni get image nya, tinggal hasFile in

            // $image = $request->items[$i]['image'];
            // if($image != null){
                
            //     $etc = $image->getClientOriginalExtension();
            //     $fileName = $this->RandomStr().'.'.$etc;
            //     $file_dest = 'images/permintaan/';
            //     $upload = $image->move('images/permintaan',$fileName);
            //     $fileName = $file_dest.$fileName;
            // }
            // else {
            //     $fileName = null;
            // }

            $fileName = null;

            $insert_item = List_permintaan::create([
                'id_join' => $insert->id,
                'id_barang' => $request->items[$i]["id_item"],
                'qty_permintaan' => $request->items[$i]["qty"],
                'qty_terima' => 0,
                'nama_item' => $request->items[$i]["nama"],
                'sat_item' => $request->items[$i]["satuan"],
                'gambar'=>$fileName,
                'acc' => true
            ]);

            if(!$insert_item){
                $response = ['messages' => 'submit request berhasil, namun submit item gagal'];
                return response()->json($response,401);
            }
            log_action($request['nama_pembuat'],text_log());
        }
        $response = ['messages' => 'submit request berhasil'];
        return response()->json($response,201);
    }

    public function approveRequestPermintaan($id){
        $data = Tb_permintaan::where('id',$id)->first();
        $data->approved = 1;

        $update = $data->save();
        if($update){
            $response = ['messages' => 'success approve request permintaan'];
            return response()->json($response, 201);
        }
        else{
            $response = ['messages' => 'failed approve request permintaan'];
            return response()->json($response, 401);
        }
    }

    public function tolakRequestPermintaan($id){
        $data = Tb_permintaan::where('id',$id)->first();
        $data->approved = 2;

        $update = $data->save();
        if($update){
            $response = ['messages' => 'success tolak request permintaan'];
            return response()->json($response, 201);
        }
        else{
            $response = ['messages' => 'failed tolak request permintaan'];
            return response()->json($response, 401);
        }
    }

    private function auto_num()
    {
        $q = Tb_permintaan::where('tgl_permintaan', 'like', '%'.date('Y').'%')->latest('created_at')->first();
        if ($q){
            $kode = floatval(substr($q['no_permintaan'],0,3)) + 1;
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
            return "PER-P"."/I/".$tahun;
            break;
        case 2:
            return "PER-P"."/II/".$tahun;
            break;
        case 3:
            return "PER-P"."/III/".$tahun;
            break;
        case 4:
            return "PER-P"."/IV/".$tahun;
            break;
        case 5:
            return "PER-P"."/V/".$tahun;
            break;
        case 6:
            return "PER-P"."/VI/".$tahun;
            break;
        case 7:
            return "PER-P"."/VII/".$tahun;
            break;
        case 8:
            return "PER-P"."/VIII/".$tahun;
            break;
        case 9:
            return "PER-P"."/IX/".$tahun;
            break;
        case 10:
            return "PER-P"."/X/".$tahun;
            break;
        case 11:
            return "PER-P"."/XI/".$tahun;
            break;
        case 12:
            return "PER-P"."/XII/".$tahun;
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
