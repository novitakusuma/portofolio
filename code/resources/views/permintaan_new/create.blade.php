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
                        <form role="form" action="{{ route('permintaan_new.store') }}" method="post" enctype="multipart/form-data">
                            {{ csrf_field() }}
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="username">Dibuat Oleh</label>
                                            <input type="text" class="form-control" name="dibuat_oleh" value="{!! Auth::user()->name !!}" readonly>
                                        </div>
                                        <div class="form-group">
                                            <label for="name">Jenis Permintaan</label>
                                            <span class="text-red" style="font-size:8pt;color:red"> *harus di isi</span>
                                            <select name="jenis_kat" class="form-control" id="jenis_kat" required>
                                                <option>Pilih Jenis Permintaan</option>
                                                <option value="0">Lokal</option>
                                                <option value="2">Import</option>
                                                <option value="1">Import dan Lokal</option>
                                            </select>
                                        </div>
                                        <div class="form-group">
                                            <label for="username">File Attachment</label>
                                            <input type="file" class="form-control" name="file_upload">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label>Tanggal Permintaan</label>
                                            <span class="text-red" style="font-size:8pt;color:red"> *harus di isi</span>
                                            <input type="date" class="form-control" name="tgl_permintaan" value="{{ date('Y-m-d') }}" readonly>
                                        </div>
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="urgensi">Urgensi Permintaan</label>
                                                    <span class="text-red" style="font-size:8pt;color:red"> *harus di isi</span>
                                                    <select name="urgensi" class="form-control" id="urgensi" required>
                                                        <option>Pilih Urgensi</option>
                                                        <option value="1">Tidak Urgent</option>
                                                        <option value="2">Urgent</option>
                                                        <option value="3">Sangat Urgent</option>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="urgensi">Batas Waktu Harian</label>
                                                    <span class="text-red" style="font-size:8pt;color:red"> *harus di isi</span>
                                                    <input required autocomplete="off" type="number" class="form-control" placeholder="Batas Waktu" min=1 name="batas_waktu" required>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <label for="keterangan">Keterangan</label>
                                            <textarea colspan="3" class="form-control" name="keterangan" placeholder="Keterangan"></textarea>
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
    var b = 0;
    $('#add').click(function() {
    b++;
    
    // 1. Append elemen baru
    $('#tambah').append(`
        <br>
        <div class="panel panel-primary" id="form_item${b}">
            <label class="accordion_data" id="accordion_label${b}">Form Barang #${b}</label>
            <div class="isi" style="max-height: 0; overflow: hidden;">
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="name">Nama Item</label>
                            <select name="kode_item[]" id="kode_item${b}" class="form-control id_nm select2" style="width:100%" required>
                                <option value="" disabled selected style="font-size:30px">Pilih Barang</option>
                                @foreach ($brg as $barang)
                                    <option id="barang-{{$barang->id}}" value="{{ $barang->id }}" data-name1="{{$barang->name}}" data-satuan1="{{$barang['get_sat']['nama_satuan']}}" data-stok1="{{$barang['qty_barang']}}" data-last_order1="{{$barang['last_order']}}">{{ $barang->name}}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="name">Nama Lain</label>
                            <input type="text" class="form-control" name="nama_lain[]" id="nama_lain${b}" placeholder="Nama Lain">
                        </div>
                        <div class="form-group">
                            <label for="name">Spesifikasi Tambahan</label>
                            <textarea class="form-control" name="spesifikasi[]" id="spesifikasi${b}" placeholder="Spesifikasi"></textarea>
                        </div>
                        <div class="form-group">
                            <label for="name">Kategori Barang</label>
                            <select name="kategori_barang[]" class="form-control" id="kategori_barang${b}" required>
                                <option>Pilih Kategori</option>
                                <option value="1">Alat kerja / Asset</option>
                                <option value="2">Consumable</option>
                            </select>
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

    // Inisialisasi Select2
    $(`#kode_item${b}`).select2({ width: '100%' });
    $(`#kode_line${b}`).select2({ width: '100%' });
    $(`#ppic${b}`).select2({ width: '100%' });
    $(`#kode_item${b}`).change(function () {
        var ambilSatuan1 = $("#barang-"+this.value).data('satuan1');
        var ambilName1 = $("#barang-"+this.value).data('name1');
        var ambilStok1 = $("#barang-"+this.value).data('stok1');
        var ambilLastOrder1 = $("#barang-"+this.value).data('last_order1');
        $(`#satuan${b}`).val(ambilSatuan1);
        $(`#name${b}`).val(ambilName1);
        $(`#stok${b}`).val(ambilStok1);
        $(`#last_order${b}`).val(ambilLastOrder1);
    });
});

</script>
@stop