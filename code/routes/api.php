<?php

use Illuminate\Http\Request;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:api');

// pembelian //
Route::get('all_pembelian', 'Api\ApiController@all_pembelian')->middleware('auth:api');
Route::get('/pembelian_import', 'Api\ApiController@pembelian_import');
Route::get('/show_pembelian/{id}', 'Api\ApiController@show_pembelian');
Route::get('/search_pembelian', 'Api\ApiController@search_pembelian');
Route::get('/update_progres', 'Api\ApiController@update_progres');
Route::get('/update_progres_po', 'Api\ApiController@update_progres_po');

// pembelian_new (SKU) //
Route::get('all_pembelian_new', 'Api\ApiController@all_pembelian_new');

// jenis barang //
Route::get('/all_jenis_barang', 'Api\JenisBarangController@index');
Route::post('/store_jenis_barang','Api\JenisBarangController@store');
Route::post('/edit_jenis_barang/{id}','Api\JenisBarangController@edit');

// permintaan //
Route::get('/all_request_permintaan','Api\PermintaanController@index');
Route::post('/create_request_permintaan','Api\PermintaanController@store');
Route::get('/approve_request_permintaan/{id}','Api\PermintaanController@approveRequestPermintaan');
Route::get('/decline_request_permintaan/{id}','Api\PermintaanController@tolakRequestPermintaan');

// item pabrik pengambilan //
Route::get('/pengambilan_pabrik', 'Api\ApiController@pengambilan_pabrik');
Route::get('/barang_pabrik', 'Api\ApiController@barang_pabrik');

//stock
Route::get('/all_stok','Api\StokController@index');