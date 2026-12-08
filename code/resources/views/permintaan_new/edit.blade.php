@extends('layouts.master')
@section('css')
<style>
.accordion1 {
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

.active_data, .accordion1:hover {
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
						<a href="{!! route('permintaan.create') !!}">Tabel Permintaan Barang </a>
					</li>
                    <li class="separator">
						<i class="flaticon-right-arrow"></i>
					</li>
                    <li class="nav-item">
						<a href="#">Ubah Permintaan Barang </a>
					</li>
				</ul>
			</div>
            <div class="row">
				<div class="col-md-12">
                    <div class="card">
                        <div class="card-header">
                            <h4>Form Permintaan Barang</h4>
                        </div>
                        <div class="card-body">
                            <form role="form" action="{{ route('permintaan_new.update', $data->id) }}" method="post" enctype="multipart/form-data">
                                {{ csrf_field() }}
                                {{ method_field('put') }}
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
                                                <option value="0" @if($data->jenis_kat == 0) selected @endif>LOKAL</option>
                                                <option value="2" @if($data->jenis_kat == 2) selected @endif>IMPORT</option>
                                                <option value="1" @if($data->jenis_kat == 1) selected @endif>IMPORT & LOKAL</option>
                                            </select>
                                        </div>
                                        <div class="form-group">
                                            <label for="username">File Attachment</label>
                                            @if($data->file_upload != null)
                                            <a href="{{ url($data->file_upload) }}"> | Preview file</a>
                                            @endif
                                            <input type="file" class="form-control" name="file_upload">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label>Tanggal Permintaan</label>
                                            <span class="text-red" style="font-size:8pt;color:red"> *harus di isi</span>
                                            <input type="date" class="form-control" name="tgl_permintaan"  value="{!! $data->tgl_permintaan !!}" readonly>
                                        </div>
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="urgensi">Urgensi Permintaan</label>
                                                    <span class="text-red" style="font-size:8pt;color:red"> *harus di isi</span>
                                                    <select name="urgensi" class="form-control" id="urgensi">
                                                        <option value="1" @if($data->urgensi == 1) selected @endif>Tidak Urgent</option>
                                                        <option value="2" @if($data->urgensi == 2) selected @endif>Urgent</option>
                                                        <option value="3" @if($data->urgensi == 3) selected @endif>Sangat Urgent</option>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="urgensi">Batas Waktu Harian</label>
                                                    <span class="text-red" style="font-size:8pt;color:red"> *harus di isi</span>
                                                    <input required value="{!! $data->batas_waktu !!}" autocomplete="off" type="number" class="form-control" placeholder="Batas Waktu" min=1 name="batas_waktu" required>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <label for="keterangan">Keterangan</label>
                                            <textarea colspan="3" class="form-control" name="keterangan" placeholder="Keterangan">{!! $data['keterangan'] !!}</textarea>
                                        </div>
                                    </div>
                                </div>
                                <hr>
                                <br>
                                <div class="row">
                                    <div class="col-12 col-md-12">
                                        <button type="button" name="add" id="add" onclick=";" class="btn btn-success" style="float: right;">Tambah Item</button>
                                        <br><br><br>
                                    </div>
                                    <div class="col-md-12">
                                        @foreach($data['get_list'] as $list)
                                        <div class="panel-body" id="list_item_{!! $list['id'] !!}">
                                            <div class="panel panel-primary">
                                                <label class="accordion1">{!! $list['get_brg']['get_nama_barang']['name'] !!}</label>
                                                <div class="isi" style="max-height: 0; overflow: hidden;">
                                                    <div class="row">
                                                        <div class="col-md-6">
                                                            <input type="hidden" name="id_list[]" value="{!! $list['id'] !!}">
                                                            <div class="form-group">
                                                                <label for="name">Nama Item</label>
                                                                <select name="kode_item[]" id="kode_item" class="form-control id_nm select2" style="width:100%" required>
                                                                    <option value="" disabled selected style="font-size:30px">Pilih Barang</option>
                                                                    @foreach ($brgs as $barang)
                                                                        <option id="barang-{{$barang->id}}" value="{{ $barang->id }}" data-name1="{{$barang->name}}" data-satuan1="{{$barang['get_sat']['nama_satuan']}}" data-stok1="{{$barang['qty_barang']}}" data-last_order1="{{$barang['last_order']}}" @if($list->id_barang==$barang->id) selected @endif>{{ $barang->name}}</option>
                                                                    @endforeach
                                                                </select>
                                                            </div>
                                                            <div class="form-group">
                                                                <label for="name">Nama Lain</label>
                                                                <input type="text" class="form-control" name="nama_lain[]" value="{!! $list['nama_lain'] !!}" placeholder="Nama Lain">
                                                            </div>
                                                            <div class="form-group">
                                                                <label for="name">Spesifikasi Tambahan</label>
                                                                <textarea class="form-control" name="spesifikasi[]" placeholder="Spesifikasi">{!! $list['qty_permintaan'] !!}</textarea>
                                                            </div>
                                                            <div class="form-group">
                                                                <label for="name">Kategori Barang</label>
                                                                <select name="kategori_barang[]" class="form-control" id="kategori_barang" required>
                                                                    <option>Pilih Kategori</option>
                                                                    <option value="1" @if($list->kategori=="1") selected @endif>Alat kerja / Asset</option>
                                                                    <option value="2" @if($list->kategori=="2") selected @endif>Consumable</option>
                                                                </select>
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
                                                                            <option value="{{ $kode['id'] }}" @if($list->id_line==$kode->id) selected @endif>{{ $kode['division']['name']."-".$kode['description'] }}</option>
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
                                                                            <option value="{{ $ppic_['id'] }}" @if($list->diminta_oleh==$ppic_->id) selected @endif >{{ $ppic_['nama'] }}</option>
                                                                            @endforeach
                                                                        </select>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="row">
                                                                <div class="col-md-6">
                                                                    <div class="form-group">
                                                                        <label for="name">Sisa Stok</label>
                                                                        <input type="number" class="form-control" name="stok[]" id="stok" value="{!! $list['get_brg']['qty_barang'] !!}" autocomplete="off" placeholder="Sisa Stok" min="1" readonly>
                                                                    </div>
                                                                </div>
                                                                <div class="col-md-6">
                                                                    <div class="form-group">
                                                                        <label for="name">Satuan Barang</label>
                                                                        <input type="text" class="form-control " style="height:10%" id="satuan" value="{!! $list['get_brg']['get_sat']['nama_satuan'] !!}" name="satuan[]" placeholder="Satuan" readonly>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="row">
                                                                <div class="col-md-6">
                                                                    <div class="form-group">
                                                                        <label for="name">Qty Pemintaan</label>
                                                                        <input type="number" class="form-control" name="qty[]" value="{!! $list['qty_permintaan'] !!}" autocomplete="off" placeholder="Qty" min="1" required>
                                                                    </div>
                                                                </div>
                                                                <div class="col-md-6">
                                                                    <div class="form-group">
                                                                        <label for="name">Pembelian Terakhir</label>
                                                                        <input type="text" class="form-control" id="last_order" style="height:10%" name="last_order[]" value="{!! $list['get_brg']['last_order'] !!}" placeholder="Last Order" readonly>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="form-group">
                                                                <label for="name">Gambar/Foto Barang</label>
                                                                @if($list->gambar != null)
                                                                <a href="{{ url($list->gambar) }}"> | Preview file</a>
                                                                @endif
                                                                <input type="file" class="form-control" name="gambar">
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        @endforeach                                        
                                    </div>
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
	var acc = document.getElementsByClassName("accordion1");
    var close = document.getElementsByClassName("fa-close");
    var isi = document.getElementsByClassName("isi");
    var i;
    for (i = 0; i < acc.length; i++) {
    acc[i].addEventListener("click", function() {
        this.classList.toggle("active1");
        var panel = this.nextElementSibling;
        if (panel.style.maxHeight) {
        panel.style.maxHeight = null;
        } else {
        panel.style.maxHeight = panel.scrollHeight + "px";
        }
    });
    }
    $(".select2").select2();
    $(".select_2_").select2();

    var b = 0;
    $('#add').click(function() {
    b++;
    
    $('#tambah').append(`
        <div class="panel panel-primary" id="form_item${b}">
            <label class="accordion1" id="accordion_label${b}">Form Tambah Barang #${b}</label>
            <div class="isi" style="max-height: 0; overflow: hidden;">
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="name">Nama Item</label>
                            <select name="kode_item[]" id="kode_item${b}" class="form-control id_nm select2" style="width:100%">
                                <option value="" disabled selected style="font-size:30px">Pilih Barang</option>
                                @foreach ($brgs as $barang)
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

    const labelBaru = document.getElementById(`accordion_label${b}`);

    if (labelBaru) {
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