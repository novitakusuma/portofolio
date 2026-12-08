@extends('layouts.master')
@section('css')
<style>
.accordion_data {
  background-color: #eee;
  color: #444;
  cursor: pointer;
  padding: 8px;
  width: 100%;
  border: none;
  text-align: left;
  outline: none;
  font-size: 15px;
  transition: 0.4s;
}

.active_data, .accordion_data:hover {
  background-color: #ccc;
}

.isi {
  padding: 0 18px;
  background-color: white;
  max-height: 0;
  overflow: hidden;
  transition: max-height 0.2s ease-out;
}

</style>
@stop
@section('content')

<div class="main-panel">
    <div class="content">
        <div class="page-inner">
			<div class="page-header">
				<h4 class="page-title">Permintaan Barang</h4>
				<ul class="breadcrumbs">
					<li class="nav-home">
						<a href="#">
							<i class="flaticon-home"></i>
						</a>
					</li>
					<li class="separator">
						<i class="flaticon-right-arrow"></i>
					</li>
					<li class="nav-item">
						<a href="#">Permintaan Barang</a>
					</li>
                    <li class="separator">
						<i class="flaticon-right-arrow"></i>
					</li>
					<li class="nav-item">
						<a href="{!! route('permintaan_new.index') !!}">Tabel Permintaan Barang</a>
					</li>
					<li class="separator">
						<i class="flaticon-right-arrow"></i>
					</li>
					<li class="nav-item">
						<a href="#">Form Permintaan</a>
					</li>
				</ul>
			</div>
            <div class="row">
				<div class="col-md-12">
                    <div class="card">
                        <div class="card-header">
                            <h4>Form Permintaan Barang</h4>
                        </div>
                        <form role="form" action="{{ route('permintaan.store') }}" method="post" enctype="multipart/form-data">
                            {{ csrf_field() }}
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for = "dibuat_oleh">Dibuat Oleh</label>
                                            <input type="text" class="form-control" name="dibuat_oleh" id="dibuat_oleh" value="{!! Auth::user()->name !!}" readonly>
                                        </div>
                                        <div class="form-group">
                                            <label for="jenis_kat">Jenis Permintaan</label>
                                            <span class="text-red" style="font-size:8pt;color:red"> *harus di isi</span>
                                            <select name="jenis_kat" class="form-control" id="jenis_kat" required>
                                                <option>Pilih Jenis Permintaan</option>
                                                <option value="0">Lokal</option>
                                                <option value="2">Import</option>
                                                <option value="1">Import dan Lokal</option>
                                            </select>
                                        </div>
                                        <div class="form-group">
                                            <label for="file_upload">File Attachment</label>
                                            <input type="file" class="form-control" name="file_upload" id="file_upload">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="tgl_permintaan">Tanggal Permintaan</label>
                                            <span class="text-red" style="font-size:8pt;color:red"> *harus di isi</span>
                                            <input type="date" class="form-control" name="tgl_permintaan" id="tgl_permintaan" value="{{ date('Y-m-d') }}" readonly>
                                        </div>
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="urgensi">Urgensi Permintaan</label>
                                                    <span class="text-red" style="font-size:8pt;color:red"> *harus di isi</span>
                                                    <select name="urgensi" class="form-control" id="urgensi" required>
                                                        <option value="Pilih Urgensi">Pilih Urgensi</option>
                                                        <option value="1">Tidak Urgent</option>
                                                        <option value="2">Urgent</option>
                                                        <option value="3">Sangat Urgent</option>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="level_urgensi">Level Urgensi</label>
                                                    <span class="text-red" style="font-size:8pt;color:red"> *harus di isi</span>
                                                    <select name="level_urgensi" class="form-control" id="level_urgensi" disabled>
                                                        <option>Pilih Urgensi</option>
                                                        <option value="1">Level 1</option>
                                                        <option value="2">Level 2</option>
                                                        <option value="3">Level 3</option>
                                                    </select>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <label for="keterangan">Keterangan</label>
                                            <textarea colspan="3" class="form-control" name="keterangan" id="keterangan" placeholder="Keterangan"></textarea>
                                        </div>
                                    </div>
                                </div>
                                <hr>
                                <br>
                                <div class="row">
                                    <div class="col-12 col-md-12">
                                        <button type="button" name="add" id="add" onclick=";" class="btn btn-success" style="float: right;">Tambah Item</button>
                                    </div>
                                    <br><br>
                                    <div class="col-md-12">
                                        <div class="panel-body" id="tambah">
                                            <br>
                                            <div class="panel panel-primary" id="form_item">
                                                <label class="accordion_data" id="accordion_label">Form Barang</label>
                                                <div class="isi" style="max-height: 0; overflow: hidden;">
                                                    <div class="row">
                                                        <div class="col-md-6">
                                                            <div class="form-group">
                                                                <label for="name">Nama Item</label>
                                                                <select name="kode_item[]" id="kode_item" class="form-control id_nm select2" style="width:100%" required>
                                                                    <option value="" disabled selected style="font-size:30px">Pilih Barang</option>
                                                                    @foreach ($brg2 as $barang)
                                                                        <option id="barang-{{$barang->id}}" value="{{ $barang->id }}" data-name="{{$barang->name}}" data-satuan="{{$barang['get_sat']['nama_satuan']}}" data-satuan_new="{{$barang['get_sat']['nama_satuan']}}" data-stok="{{$barang['qty_barang']}}" data-last_order="{{$barang['last_order']}}">@if($barang->nama_barang == null){{ $barang->nama_klasifikasi}} @else {{ $barang->nama_barang}} @endif</option>
                                                                    @endforeach
                                                                </select>
                                                            </div>
                                                            <div class="form-group">
                                                                <label for="name">Nama Lain</label>
                                                                <input type="text" class="form-control" name="nama_lain[]" id="nama_lain" placeholder="Nama Lain">
                                                            </div>
                                                            <div class="form-group">
                                                                <label for="name">Spesifikasi Tambahan</label>
                                                                <textarea rows="5" class="form-control" name="spesifikasi[]" id="spesifikasi" placeholder="Spesifikasi"></textarea>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-6">
                                                            <div class="row">
                                                                <div class="col-md-6">
                                                                    <div class="form-group">
                                                                        <label for="name">Line</label>
                                                                        <select class="form-control id_line select_2_" style="width:100%" name="kode_line[]" id="kode_line" required>
                                                                            <option value="" selected>Pilih Line</option>
                                                                            @foreach($kode_line as $kode)
                                                                            <option value="{{ $kode['id'] }}">{{ $kode['division']['name']."-".$kode['description'] }}</option>
                                                                            @endforeach
                                                                        </select>
                                                                    </div>
                                                                </div>
                                                                <div class="col-md-6">
                                                                    <div class="form-group">
                                                                        <label for="name">Diminta Oleh</label>
                                                                        <select class="form-control id_pic select_2_" style="width:100%" name="ppic[]" id="ppic" required>
                                                                            <option value="" selected>Pilih PIC</option>
                                                                                @foreach($ppic as $ppic_)
                                                                                <option value="{{ $ppic_['id'] }}">{{ $ppic_['nama'] }}</option>
                                                                                @endforeach
                                                                            </select>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <div class="row">
                                                                    <div class="col-md-6">
                                                                        <div class="form-group">
                                                                            <label for="name">Sisa Stok</label>
                                                                            <input type="number" class="form-control" name="stok[]" id="stok" autocomplete="off" placeholder="Sisa Stok" min="1" readonly>
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-md-6">
                                                                        <div class="form-group">
                                                                            <label for="name">Satuan Barang</label>
                                                                            <input type="text" class="form-control " style="height:10%" name="satuan[]" id="satuan" placeholder="Satuan" readonly>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <div class="row">
                                                                    <div class="col-md-6">
                                                                        <div class="form-group">
                                                                            <label for="name">Qty Pemintaan</label>
                                                                            <input type="number" class="form-control" name="qty[]" id="qty" autocomplete="off" placeholder="Qty" min="1" required>
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-md-6">
                                                                        <div class="form-group">
                                                                            <label for="name">Pembelian Terakhir</label>
                                                                            <input type="text" class="form-control" style="height:10%" name="last_order[]" id="last_order" placeholder="Last Order" readonly>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <div class="form-group">
                                                                    <label for="name">Gambar/Foto Barang</label>
                                                                    <input type="file" class="form-control" name="gambar[]" id="gambar">
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <br><br>
                                    <button type="submit" class="btn btn-primary" style="float: right" onclick="if (!confirm('Buat permintaan barang baru?')) { return false }">Simpan</button>
                                    <br><br><br>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
@section('js')
<script>
    $(document).ready(function() {
        $('#urgensi').on('change', function() {
            var nilai = $(this).val();
            if (nilai == "1") {
                $('#level_urgensi').prop('disabled', false);
            } else {
                $('#level_urgensi').prop('disabled', true);
            }
        });

        $(document).on('click', '.accordion_data', function() {
            var content = $(this).next('.isi');
            
            if (content.css('max-height') === '0px') {
                content.css({
                    'max-height': '2000px', // Buka
                    'overflow': 'visible'
                });
            } else {
                content.css({
                    'max-height': '0px', // Tutup
                    'overflow': 'hidden'
                });
            }
        });

        $('.isi').first().css({
            'max-height': '2000px',
            'overflow': 'visible'
        });

        $(`#kode_item`).select2({ width: '100%' });
        $(`#kode_line`).select2({ width: '100%' });
        $(`#ppic`).select2({ width: '100%' });
        $(`#kode_item`).change(function () {
            var ambilSatuan = $("#barang-"+this.value).data('satuan');
            var ambilName = $("#barang-"+this.value).data('name');
            var ambilStok = $("#barang-"+this.value).data('stok');
            var ambilLastOrder = $("#barang-"+this.value).data('last_order');
            $(`#satuan`).val(ambilSatuan);
            $(`#name`).val(ambilName);
            $(`#stok`).val(ambilStok);
            $(`#last_order`).val(ambilLastOrder);
        });
    });

    var b = 0;
    $('#add').click(function() {
    b++;
    
    // 1. Append elemen baru
    $('#tambah').append(`
        <br>
        <div class="panel panel-primary" id="form_item${b}">
            <label class="accordion_data" id="accordion_label${b}">Form Barang</label>
            <div class="isi" style="max-height: 0; overflow: hidden;">
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="name">Nama Item</label>
                            <select name="kode_item[]" id="kode_item${b}" class="form-control id_nm select2" style="width:100%" required>
                                <option value="" disabled selected style="font-size:30px">Pilih Barang</option>
                                @foreach ($brg2 as $barang)
                                    <option id="barang-{{$barang->id}}" value="{{ $barang->id }}" data-name1="{{$barang->name}}" data-satuan1="{{$barang['get_sat']['nama_satuan']}}" data-satuan_new1="{{$barang['get_sat']['nama_satuan']}}" data-stok1="{{$barang['qty_barang']}}" data-last_order1="{{$barang['last_order']}}">@if($barang->nama_barang == null){{ $barang->nama_klasifikasi}} @else {{ $barang->nama_barang}} @endif</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="name">Nama Lain</label>
                            <input type="text" class="form-control" name="nama_lain[]" id="nama_lain${b}" placeholder="Nama Lain">
                        </div>
                        <div class="form-group">
                            <label for="name">Spesifikasi Tambahan</label>
                            <textarea rows="5" class="form-control" name="spesifikasi[]" id="spesifikasi${b}" placeholder="Spesifikasi"></textarea>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="name">Line</label>
                                    <select class="form-control id_line select_2_" style="width:100%" name="kode_line[]" id="kode_line${b}" required>
                                        <option value="" selected>Pilih Line</option>
                                        @foreach($kode_line as $kode)
                                        <option value="{{ $kode['id'] }}">{{ $kode['division']['name']."-".$kode['description'] }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="name">Diminta Oleh</label>
                                    <select class="form-control id_pic select_2_" style="width:100%" name="ppic[]" id="ppic${b}" required>
                                        <option value="" selected>Pilih PIC</option>
                                            @foreach($ppic as $ppic_)
                                            <option value="{{ $ppic_['id'] }}">{{ $ppic_['nama'] }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="name">Sisa Stok</label>
                                        <input type="number" class="form-control" name="stok[]" id="stok${b}" autocomplete="off" placeholder="Sisa Stok" min="1" readonly>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="name">Satuan Barang</label>
                                        <input type="text" class="form-control " style="height:10%" name="satuan[]" id="satuan${b}" placeholder="Satuan" readonly>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="name">Qty Pemintaan</label>
                                        <input type="number" class="form-control" name="qty[]" id="qty${b}" autocomplete="off" placeholder="Qty" min="1" required>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="name">Pembelian Terakhir</label>
                                        <input type="text" class="form-control" style="height:10%" name="last_order[]" id="last_order${b}" placeholder="Last Order" readonly>
                                    </div>
                                </div>
                            </div>
                            <div class="form-group">
                                <label for="name">Gambar/Foto Barang</label>
                                <input type="file" class="form-control" name="gambar[]" id="gambar${b}">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    `);

    // 2. Ambil elemen yang baru saja dibuat
    const labelBaru = document.getElementById(`accordion_label${b}`);

    // 3. Pasang Event Listener
    if (labelBaru) { // Pastikan elemen ditemukan
        labelBaru.addEventListener("click", function() {
            this.classList.toggle("active_data");
            var panel = this.nextElementSibling;
            if (panel.style.maxHeight && panel.style.maxHeight !== "0px") {
                panel.style.maxHeight = "0px";
            } else {
                panel.style.maxHeight = panel.scrollHeight + "px";
            }
        });
    }

    $(`#kode_item${b}`).select2({ width: '100%' });
    $(`#kode_line${b}`).select2({ width: '100%' });
    $(`#ppic${b}`).select2({ width: '100%' });

    // --- TAMBAHKAN INI: Otomatis buka accordion yang baru dibuat ---
    const panelBaru = labelBaru.nextElementSibling;
    panelBaru.style.maxHeight = panelBaru.scrollHeight + "px";
    labelBaru.classList.add("active_data");

    // Inisialisasi Select2
    $(`#kode_item${b}`).change(function () {
        // Ambil option yang sedang dipilih di dalam select ini
        var selectedOption = $(this).find(':selected');
        
        // Ambil data dari atribut data-
        var ambilSatuan1    = selectedOption.data('satuan1');
        var ambilStok1      = selectedOption.data('stok1');
        var ambilLastOrder1 = selectedOption.data('last_order1');
        var ambilName1      = selectedOption.data('name1');

        // Masukkan ke input terkait di baris yang sama
        $(`#satuan${b}`).val(ambilSatuan1);
        $(`#stok${b}`).val(ambilStok1);
        $(`#last_order${b}`).val(ambilLastOrder1);
        $(`#nama_lain${b}`).val(ambilName1); // Pastikan ID input benar
    });

    
});

</script>
@stop