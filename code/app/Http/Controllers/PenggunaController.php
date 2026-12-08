<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\User;
use App\Model\Lokasi;
use Auth;
use Carbon\Carbon;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Hash;

class PenggunaController extends Controller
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
        $datas = User::orderby('id')->paginate();
        $lokasis = Lokasi::all();
        return view('pengguna.index', compact('datas', 'lokasis'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $insert = User::create([
            'name' => strtoupper($request['name']),
            'username' => $request['username'],
            'email' => $request['email'],
            'password' => bcrypt($request['password']),
            'akses' => $request['akses'],
            'api_token' => TokenUser(),
            'active' => true
        ]);
        if($insert){
            log_action(Auth::user()->username, text_log());
            return Redirect::route('pengguna.index')->with(['message' => 'berhasil..! di tambah !','alert-type' => 'success']);
        }else{
            return Redirect::back()->with(['message' => 'gagal..! di tambah !','alert-type' => 'error']);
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
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        // tampilan untuk edit pass versi user //
        return view('pengguna.edit');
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
        $update = User::findorfail($id)->update([
            'name' => strtoupper($request['name']),
            'username' => $request['username'],
            'email' => $request['email'],
            'akses' => $request['akses']
        ]);
        if($update){
            log_action(Auth::user()->username, text_log());
            return Redirect::route('pengguna.index')->with(['message' => 'berhasil..! di ubah !','alert-type' => 'success']);
        }else{
            return Redirect::back()->with(['message' => 'gagal..! di ubah !','alert-type' => 'error']);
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
        $delete = User::find($id)->update([
            'akses' => false
        ]);
        if($delete){
            log_action(Auth::user()->username, text_log());
            return Redirect::route('pengguna.index')->with(['message' => 'berhasil..! dihapus !','alert-type' => 'success']);
        }else{
            return Redirect::back()->with(['message' => 'gagal..! dihapus !','alert-type' => 'error']);
        }
    }
}
