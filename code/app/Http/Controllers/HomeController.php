<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use  App\Model\Log_history;

class HomeController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return view('home');
    }

    public function log_activity()
    {
        $datas  = Log_history::latest('created_at')->paginate(20);
        return view('log_action.index', compact('datas'));
    }

    public function singlebar()
    {
        return view('singlebar');
    }

    public function dropdown_1()
    {
        return view('dropdown_1');
    }

    public function dropdown_2()
    {
        return view('dropdown_2');
    }
}
