<?php

namespace App\Http\Controllers;
use Validator;
use Illuminate\Http\Request;
use Auth;
use Carbon\Carbon;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\DB;
use App\Model\Divisions;

class DivisionController extends Controller
{  
    public function __construct()
    {
        $this->middleware('auth');
    }
    
    public function index()
    {
        $datas = Divisions::orderBy('created_at','desc')->paginate(10);
        return view('divisi.index', compact('datas'));
    }

    public function store(Request $request)
    {
        $insert = Divisions::create([
            'code' => strtoupper($request['code']),
            'name' => strtoupper($request['name'])
        ]);
        if($insert){
            log_action(Auth::user()->username, text_log());
            return Redirect::route('divisions.index')->with(['message' => 'berhasil..! di tambah !','alert-type' => 'success']);
        }else{
            return Redirect::back()->with(['message' => 'gagal..! di tambah !','alert-type' => 'error']);
        }
    }

    public function update(Request $request, $id)
    {
        $update = Divisions::find($id)->update([
            'code' => strtoupper($request['code']),
            'name' => strtoupper($request['name'])
        ]);
        if($update){
            log_action(Auth::user()->username, text_log());
            return Redirect::route('divisions.index')->with(['message' => 'berhasil..! di ubah !','alert-type' => 'success']);
        }else{
            return Redirect::back()->with(['message' => 'gagal..! di ubah !','alert-type' => 'error']);
        }
    }

    public function destroy($id)
    {
        $delete = Divisions::find($id)->delete();
        if($delete){
            log_action(Auth::user()->username, text_log());
            return Redirect::route('divisions.index')->with(['message' => 'berhasil..! di hapus !','alert-type' => 'success']);
        }else{
            return Redirect::back()->with(['message' => 'gagal..! di hapus !','alert-type' => 'error']);
        }
    }

    public function cari_divisi(Request $request)
    {
        $cari = $request->get('q');
        $by = $request->get('cari');
        if($by == 'name'){
            $query =  Divisions::Where('name', 'like', '%'.$cari.'%');
        }else{
            $query =  Divisions::where('code', 'like', '%'.$cari.'%');
        }
        log_action(Auth::user()->username, text_log());
        $datas = $query->paginate();
        $datas->appends($request->only('cari', 'q'));
        return view('divisi.index', compact('datas'));
    }
}