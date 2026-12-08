<?php
namespace App\Http\Controllers;

use App\Model\Divisions;
use Validator;
use Illuminate\Http\Request;
use Auth;
use Carbon\Carbon;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\DB;
use App\Model\Lines;

class LinesController extends Controller
{  
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index(Request $request)
    {
        $datas = Lines::with('division')->orderBy('created_at','desc')->paginate(10);
        $divisions = Divisions::get();
        return view('lines.index',compact('datas', 'divisions'));
    }

    public function store(Request $request)
    {
        $insert = Lines::create([
            'division_id' => strtoupper($request['divisi_id']),
            'code' => strtoupper($request['code']),
            'description' => strtoupper($request['description'])
        ]);
        if($insert){
            log_action(Auth::user()->username, text_log());
            return Redirect::route('lines.index')->with(['message' => 'berhasil..! di tambah !','alert-type' => 'success']);
        }else{
            return Redirect::back()->with(['message' => 'gagal..! di tambah !','alert-type' => 'error']);
        }
    }

    public function update(Request $request, $id)
    {
        $update = Lines::find($id)->update([
            'division_id' => strtoupper($request['divisi_id']),
            'code' => strtoupper($request['code']),
            'description' => strtoupper($request['description'])
        ]);
        if($update){
            log_action(Auth::user()->username, text_log());
            return Redirect::route('lines.index')->with(['message' => 'berhasil..! di ubah !','alert-type' => 'success']);
        }else{
            return Redirect::back()->with(['message' => 'gagal..! di ubah !','alert-type' => 'error']);
        }
    }

    public function destroy($id)
    {
        $delete = Lines::find($id)->delete();
        if($delete){
            log_action(Auth::user()->username, text_log());
            return Redirect::route('lines.index')->with(['message' => 'berhasil..! di hapus !','alert-type' => 'success']);
        }else{
            return Redirect::back()->with(['message' => 'gagal..! di hapus !','alert-type' => 'error']);
        }
    }

    public function cari_line(Request $request)
    {
        $cari = $request->get('q');
        $by = $request->get('cari');
        if($by == 'description'){
            $query =  Lines::Where('description', 'like', '%'.$cari.'%');
        }else{
            $query =  Lines::where('code', 'like', '%'.$cari.'%');
        }
        log_action(Auth::user()->username, text_log());
        $datas = $query->paginate();
        $divisions = Divisions::get();
        $datas->appends($request->only('cari', 'q'));
        return view('lines.index', compact('datas','divisions'));
    }
}