<?php

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/
Auth::routes();

Route::get('/', 'HomeController@index');
Route::get('/home', 'HomeController@index');
Route::get('/log_activity', 'HomeController@log_activity')->name('log_activity');

// route pengguna //
Route::resource('pengguna', 'PenggunaController');
Route::post('ubah_pass', 'ActionController@ubah_pass')->name('ubah_pass');
Route::get('reset_pass/{id}', 'ActionController@reset_pass')->name('reset_pass');

// route stok barang //
Route::resource('barang', 'TbStokController');
Route::get('cari_stok', 'TbStokController@cari_stok')->name('cari_stok');
Route::get('data_barang_pabrik', 'TbStokController@data_barang_pabrik')->name('data_barang_pabrik');
Route::get('delete_list_line/{id}', 'TbStokController@delete_list_line')->name('delete_list_line');
Route::get('edit_stok_lama/{id}', 'TbStokController@edit_stok_lama')->name('edit_stok_lama');
Route::get('cetak_barcode/{kode}', 'TbStokController@cetak_barcode')->name('cetak_barcode');

// route lokasi //
Route::get('lokasi/data', 'LokasiController@data')->name('lokasi.data');
Route::resource('lokasi', 'LokasiController');

// route jenis barang //
Route::resource('jenis_barang', 'JenisBarangController');
Route::get('cari_jenis', 'JenisBarangController@cari_jenis')->name('cari_jenis');

// route satuan barang //
Route::resource('satuan', 'SatuanController');
Route::get('cari_satuan', 'SatuanController@cari_satuan')->name('cari_satuan');
Route::get('get_data_barang/{id}', 'TbStokController@get_data_barang');

// route departemen //
Route::resource('departemen', 'DepartemenController');
Route::get('cari_departemen', 'DepartemenController@cari_departemen')->name('cari_departemen');

// Route Tb_Permintaan //
Route::resource('permintaan', 'TbPermintaanController');
Route::get('fix_number', 'TbPermintaanController@fix_number')->name('fix_number');
Route::get('v_permintaan/{id}', 'TbPermintaanController@v_permintaan')->name('v_permintaan');
Route::get('data/item_list_edit/{id}', 'TbPermintaanController@item_list_edit')->name('item_list_edit');
Route::get('del_list_per/{id}', 'TbPermintaanController@del_list_per')->name('del_list_per');
Route::get('cetak_permintaan/{id}', 'TbPermintaanController@cetak')->name('cetak_permintaan');
Route::get('test_cetak', 'TbPermintaanController@test_cetak')->name('test_cetak');
Route::get('data_permintaan/{id}', 'TbPermintaanController@data_permintaan')->name('data_permintaan');
Route::post('edit_permintaan/{id}', 'TbPermintaanController@edit_permintaan')->name('edit_permintaan');
Route::get('sat_item/{id}', 'TbPermintaanController@sat_item')->name('sat_item');
Route::get('cari_permintaan', 'TbPermintaanController@cari_permintaan')->name('cari_permintaan');
Route::get('list_permintaan/{id}', 'TbPermintaanController@list_permintaan')->name('list_permintaan');
Route::post('add_list', 'TbPermintaanController@add_list')->name('add_list');
Route::get('edit_list/{id}', 'TbPermintaanController@edit_list')->name('edit_list');
Route::put('update_list/{id}', 'TbPermintaanController@update_list')->name('update_list');
Route::get('delete_list/{id}', 'TbPermintaanController@delete_list')->name('delete_list');
Route::post('download_permintaan', 'TbPermintaanController@download_permintaan')->name('download_permintaan');

// Route Inbound //
Route::get('data_inbound', 'ActionController@data_inbound')->name('data_inbound');
Route::get('inbound/{id}', 'ActionController@inbound')->name('inbound');
Route::get('cari_inbound', 'ActionController@cari_inbound')->name('cari_inbound');
Route::put('inbound_post/{id}', 'ActionController@inbound_post')->name('inbound_post');
Route::get('tolak_list/{id}', 'ActionController@tolak_list')->name('tolak_list');
Route::get('closed_list/{id}', 'ActionController@closed_list')->name('closed_list');

Route::get('/scan-inbound', 'ScanController@index')->name('scan_inbound');
Route::post('/reduce-stock', 'ScanController@reduceStock');
Route::post('/tambah-stock', 'ScanController@tambahStock');
Route::get('/get-nomor-permintaan', 'ScanController@getNomorPermintaan');
Route::get('scan_pengambilan', 'ScanController@scan_pengambilan')->name('scan_pengambilan');

// Route Tb_Pengambilan //
Route::resource('pengambilan', 'TbPengambilanController');
Route::get('v_pengambilan/{id}', 'TbPengambilanController@v_pengambilan')->name('v_pengambilan');
Route::get('data/item_list_edit/{id}', 'TbPengambilanController@item_list_edit')->name('item_list_edit');
Route::get('del_list_peng/{id}', 'TbPengambilanController@del_list_peng')->name('del_list_peng');
Route::get('cetak_pengambilan/{id}', 'TbPengambilanController@cetak')->name('cetak_pengambilan');
Route::get('test_cetak', 'TbPengambilanController@test_cetak')->name('test_cetak');
Route::get('data_pengambilan/{id}', 'TbPengambilanController@data_pengambilan')->name('data_pengambilan');
Route::post('edit_pengambilan/{id}', 'TbPengambilanController@edit_pengambilan')->name('edit_pengambilan');
Route::get('sat_item/{id}', 'TbPengambilanController@sat_item')->name('sat_item');
Route::get('cari_pengambilan', 'TbPengambilanController@cari_pengambilan')->name('cari_pengambilan');

// Route Outbound //
Route::get('data_outbound', 'ActionController@data_outbound')->name('data_outbound');
Route::get('outbound/{id}', 'ActionController@outbound')->name('outbound');
Route::get('cari_outbound', 'ActionController@cari_outbound')->name('cari_outbound');
Route::put('outbound_post/{id}', 'ActionController@outbound_post')->name('outbound_post');

// Route Admin //
Route::get('lap_stok', 'AdminController@lap_stok')->name('lap_stok');
Route::get('lap_permintaan', 'AdminController@lap_permintaan')->name('lap_permintaan');
Route::get('lap_pengambilan', 'AdminController@lap_pengambilan')->name('lap_pengambilan');
Route::get('laporan_in_out', 'AdminController@laporan_in_out')->name('laporan_in_out');
Route::get('c_stok', 'AdminController@c_stok')->name('c_stok');
Route::get('cari_history', 'AdminController@cari_history')->name('cari_history');

// GetDonwload Excel //
Route::get('history_in_out', 'ActionController@history_in_out');
Route::get('downloadExcel', 'ActionController@downloadExcel');
Route::get('downloadStok', 'ActionController@downloadStok');


// INVENTORY BARU //

// route divisi //
Route::resource('divisions', 'DivisionController');
Route::get('cari_divisi', 'DivisionController@cari_divisi')->name('cari_divisi');
Route::get('/divisions/edit/{id}', 'DivisionController@edit')->name('divisions.edit');

// route line //
Route::resource('lines', 'LinesController');
Route::get('cari_line', 'LinesController@cari_line')->name('cari_line');
Route::get('/lines/edit/{id}', 'LinesController@edit')->name('lines.edit');

// route satuan //
Route::resource('satuan_barang', 'TbSatuanNewController');
Route::get('cari_satuan_barang', 'TbSatuanNewController@cari_satuan_barang')->name('cari_satuan_barang');
Route::get('/satuan_barang/edit/{id}', 'TbSatuanNewController@edit')->name('satuan_barang.edit');

// route ppic //
Route::resource('ppic', 'PpicController');

// route masa pakai //
Route::resource('masa_pakai', 'MasaPakaiController');

// route klasifikasi baru  //
Route::resource('klasifikasi_items', 'KlasifikasiItemsController');
Route::get('cari_klasifikasi', 'KlasifikasiItemsController@cari_klasifikasi')->name('cari_klasifikasi');
Route::get('/klasifikasi_satu/edit/{id}', 'KlasifikasiItemsController@edit_klasifikasi_satu')->name('klasifikasi_satu.edit');
Route::post('/klasifikasi-satu', 'KlasifikasiItemsController@save_klasifikasi_satu')->name('klasifikasi_items.satu');

///kamus local
Route::get('/klasifikasi', 'ClassificationController@index')->name('klasifikasi.index');
Route::get('cari_klasifikasi', 'ClassificationController@cari_klasifikasi')->name('cari_klasifikasi');
Route::get('cari_klasifikasi_1', 'ClassificationController@cari_klasifikasi_1')->name('cari_klasifikasi_1');
Route::post('/klasifikasi-satu', 'ClassificationController@save_klasifikasi_satu')->name('klasifikasi.satu');
Route::post('/klasifikasi-dua', 'ClassificationController@save_klasifikasi_dua')->name('klasifikasi.dua');
Route::post('/klasifikasi-tiga', 'ClassificationController@save_klasifikasi_tiga')->name('klasifikasi.tiga');
Route::get('/klasifikasi/data', 'ClassificationController@data_klasifikasi')->name('klasifikasi.data');
Route::get('/sub-klasifikasi', 'ClassificationController@get_klasifikasi_dua')->name('klasifikasi.get.sub');
Route::get('/sub-items', 'ClassificationController@get_klasifikasi_tiga')->name('klasifikasi.get.sub.items');
Route::get('/klasifikasi/lihat', 'ClassificationController@klasifikasi_level_satu')->name('klasifikasi.level.satu');
Route::get('/klasifikasi/lihat/dua', 'ClassificationController@klasifikasi_level_dua')->name('klasifikasi.level.dua');
Route::get('/klasifikasi/lihat/tiga', 'ClassificationController@klasifikasi_level_tiga')->name('klasifikasi.level.tiga');
Route::post('/klasifikasi/edit', 'ClassificationController@edit')->name('klasifikasi.edit');
Route::get('lihat_sub_tingkat_2/{id}', 'ClassificationController@lihat_sub_tingkat_2')->name('lihat_sub_tingkat_2');
Route::get('lihat_sub_tingkat_3/{id}', 'ClassificationController@lihat_sub_tingkat_3')->name('lihat_sub_tingkat_3');
Route::put('update_klasifikasi1/{id}', 'ClassificationController@update_klasifikasi1')->name('update_klasifikasi1');
Route::put('update_klasifikasi2/{id}', 'ClassificationController@update_klasifikasi2')->name('update_klasifikasi2');
Route::put('update_klasifikasi3/{id}', 'ClassificationController@update_klasifikasi3')->name('update_klasifikasi3');

// route stok barang //
Route::resource('stok', 'TbStokPabrikController');
Route::get('cari_stok_pabrik', 'TbStokPabrikController@cari_stok_pabrik')->name('cari_stok_pabrik');

// Route Tb_Permintaan //
Route::resource('permintaan_new', 'TbPermintaanNewController');
Route::get('fix_number_new', 'TbPermintaanNewController@fix_number')->name('fix_number_new');
Route::get('v_permintaan_new/{id}', 'TbPermintaanNewController@v_permintaan')->name('v_permintaan_new');
Route::get('data/item_list_edit_new/{id}', 'TbPermintaanNewController@item_list_edit')->name('item_list_edit_new');
Route::get('del_list_per_new/{id}', 'TbPermintaanNewController@del_list_per')->name('del_list_per_new');
Route::get('cetak_permintaan_new/{id}', 'TbPermintaanNewController@cetak')->name('cetak_permintaan_new');
Route::get('test_cetak_new', 'TbPermintaanNewController@test_cetak')->name('test_cetak_new');
Route::get('data_permintaan_new/{id}', 'TbPermintaanNewController@data_permintaan')->name('data_permintaan_new');
Route::post('edit_permintaan_new/{id}', 'TbPermintaanNewController@edit_permintaan')->name('edit_permintaan_new');
Route::get('sat_item_new/{id}', 'TbPermintaanNewController@sat_item')->name('sat_item_new');
Route::get('cari_permintaan_new', 'TbPermintaanNewController@cari_permintaan')->name('cari_permintaan_new');
Route::get('list_permintaan_new/{id}', 'TbPermintaanNewController@list_permintaan')->name('list_permintaan_new');
Route::post('add_list_new', 'TbPermintaanNewController@add_list')->name('add_list_new');
Route::get('edit_list_new/{id}', 'TbPermintaanNewController@edit_list')->name('edit_list_new');
Route::put('update_list_new/{id}', 'TbPermintaanNewController@update_list')->name('update_list_new');
Route::get('delete_list_new/{id}', 'TbPermintaanNewController@delete_list')->name('delete_list_new');
// Route::post('download_permintaan', 'TbPermintaanNewController@download_permintaan')->name('download_permintaan_new');

// Route Inbound //
Route::get('data_inbound_new', 'ActionController@data_inbound_new')->name('data_inbound_new');
Route::get('inbound_new/{id}', 'ActionController@inbound_new')->name('inbound_new');
Route::get('cari_inbound_new', 'ActionController@cari_inbound_new')->name('cari_inbound_new');
Route::put('inbound_post_new/{id}', 'ActionController@inbound_post_new')->name('inbound_post_new');
Route::get('tolak_list_new/{id}', 'ActionController@tolak_list_new')->name('tolak_list_new');
Route::get('closed_list_new/{id}', 'ActionController@closed_list_new')->name('closed_list_new');

// Route Tb_Pengambilan //
Route::resource('pengambilan_new', 'TbPengambilanNewController');
Route::get('v_pengambilan_new/{id}', 'TbPengambilanNewController@v_pengambilan_new')->name('v_pengambilan_new');
Route::get('data/item_list_edit_new/{id}', 'TbPengambilanNewController@item_list_edit_new')->name('item_list_edit_new');
Route::get('del_list_peng_new/{id}', 'TbPengambilanNewController@del_list_peng_new')->name('del_list_peng_new');
Route::get('cetak_pengambilan_new/{id}', 'TbPengambilanNewController@cetak_new')->name('cetak_pengambilan_new');
Route::get('test_cetak_new', 'TbPengambilanNewController@test_cetak_new')->name('test_cetak_new');
Route::get('data_pengambilan_new/{id}', 'TbPengambilanNewController@data_pengambilan_new')->name('data_pengambilan_new');
Route::post('edit_pengambilan_new/{id}', 'TbPengambilanNewController@edit_pengambilan_new')->name('edit_pengambilan_new');
Route::get('sat_item_new/{id}', 'TbPengambilanNewController@sat_item_new')->name('sat_item_new');
Route::get('cari_pengambilan_new', 'TbPengambilanNewController@cari_pengambilan_new')->name('cari_pengambilan_new');
Route::put('update_list_peng_new/{id}', 'TbPengambilanNewController@update_list')->name('update_list_peng_new');
Route::post('add_list_peng_new', 'TbPengambilanNewController@add_list')->name('add_list_peng_new');

// Route Outbound //
Route::get('data_outbound_new', 'ActionController@data_outbound_new')->name('data_outbound_new');
Route::get('outbound_new/{id}', 'ActionController@outbound_new')->name('outbound_new');
Route::get('cari_outbound_new', 'ActionController@cari_outbound_new')->name('cari_outbound_new');
Route::put('outbound_post_new/{id}', 'ActionController@outbound_post_new')->name('outbound_post_new');

// route SKU //
Route::resource('sku', 'SkuController');
Route::get('cari_stok_pabrik', 'TbStokPabrikController@cari_stok_pabrik')->name('cari_stok_pabrik');

// Route Tb_Pergantian //
Route::resource('pergantian_new', 'TbPergantianNewController');
Route::get('v_pergantian_new/{id}', 'TbPergantianNewController@v_pergantian_new')->name('v_pergantian_new');
Route::get('data/item_list_edit_new/{id}', 'TbPergantianNewController@item_list_edit_new')->name('item_list_edit_new');
Route::get('del_list_perg_new/{id}', 'TbPergantianNewController@del_list_perg_new')->name('del_list_perg_new');
Route::get('cetak_pergantian_new/{id}', 'TbPergantianNewController@cetak_new')->name('cetak_pergantian_new');
Route::get('test_cetak_new', 'TbPergantianNewController@test_cetak_new')->name('test_cetak_new');
Route::get('data_pergantian_new/{id}', 'TbPergantianNewController@data_pergantian_new')->name('data_pergantian_new');
Route::post('edit_pergantian_new/{id}', 'TbPergantianNewController@edit_pergantian_new')->name('edit_pergantian_new');
Route::get('sat_item_new/{id}', 'TbPergantianNewController@sat_item_new')->name('sat_item_new');
Route::get('cari_pergantian_new', 'TbPergantianNewController@cari_pergantian_new')->name('cari_pergantian_new');
Route::put('update_list_perg_new/{id}', 'TbPergantianNewController@update_list')->name('update_list_perg_new');
Route::post('add_list_perg_new', 'TbPergantianNewController@add_list')->name('add_list_perg_new');

Route::resource('pengajuan_asset', 'PengajuanAssetController');
Route::resource('serah_terima', 'SerahTerimaController');

Route::get('penyerahan_asset', 'TbPengambilanNewController@penyerahan_asset')->name('penyerahan_asset');
Route::get('penyerahan_asset_create', 'TbPengambilanNewController@penyerahan_asset_create')->name('penyerahan_asset_create');

Route::get('show_asset/{id}', 'TbStokPabrikController@show_asset')->name('show_asset');


//Stok asset
Route::resource('stok', 'TbAssetController');
Route::get('cari_barang', 'TbAssetController@cari_barang')->name('cari_barang');
Route::get('cetak-barcode/{kode}', 'TbAssetController@cetak-barcode')->name('cetak-barcode');