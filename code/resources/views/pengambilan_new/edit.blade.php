@extends('layouts.master')
@section('content')
<div class="main-panel">
    <div class="content">
        <div class="page-inner">
			<div class="page-header">
				<h4 class="page-title">Pengambilan Barang</h4>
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
						<a href="#">Pengambilan Barang</a>
					</li>
					<li class="separator">
						<i class="flaticon-right-arrow"></i>
					</li>
					<li class="nav-item">
						<a href="{!! route('pengambilan_new.create') !!}">Form Pengambilan</a>
					</li>
				</ul>
			</div>
            <div class="row">
				<div class="col-md-12">
                    <div class="card">
                        <div class="card-header">
                            <h4>Form Pengambilan Barang</h4>
                        </div>
                        <div class="card-body">
                            <form role="form" action="{{ route('pengambilan_new.update', $data->id) }}" method="post" enctype="multipart/form-data">
                                {{ csrf_field() }}
                                {{ method_field('put') }}
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="username">Dibuat Oleh</label>
                                            <input type="text" class="form-control" name="dibuat_oleh" value="{!! Auth::user()->name !!}" readonly>
                                        </div>
                                        <div class="form-group">
                                            <label>Tanggal Pengambilan</label>
                                            <span class="text-red" style="font-size:8pt;color:red"> *harus di isi</span>
                                            <input type="date" class="form-control" name="tgl_pengambilan"  value="{!! $data->tgl_pengambilan !!}" required>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="name">Kode Line</label>
                                                    <span class="text-red" style="font-size:8pt;color:red"> *harus di isi</span>
                                                    <select class="form-control c-select col-md-12 select_2" style="width:1200px;" data-plugin="select2" name="kode_line" id="kode_line">
                                                        <option value="" selected>Pilih Kode Line</option>
                                                        @foreach($kode_line as $kode)
                                                        <option value="{{ $kode['id'] }}" @if($data->kode_line == $kode->id) selected @endif>{{ $kode['code'] }}</option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                            </div> 
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="name">Diminta Oleh</label>
                                                    <span class="text-red" style="font-size:8pt;color:red"> *harus di isi</span>
                                                    <select class="form-control c-select col-md-12 select_2" style="width:1200px;" data-plugin="select2" name="ppic" id="ppic">
                                                        <option value="" selected>Pilih PPIC</option>
                                                        @foreach($ppic as $ppic_)
                                                        <option value="{{ $ppic_['id'] }}" @if($data->ppic == $ppic_->id) selected @endif>{{ $ppic_['nama'] }}</option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <label for="keterangan">Keterangan</label>
                                            <textarea colspan="3" class="form-control" name="keterangan" placeholder="Keterangan">{{$data['keterangan']}}</textarea>
                                        </div>
                                    </div>
                                </div>
                                <br>
                                <button type="submit" class="btn btn-primary" style="float: right" onclick="if (!confirm('Edit pengambilan barang ini?')) { return false }">Simpan</button>
</form>
                                <br>
                                <br>
                                <br>
                                <hr>
                                <br>
                                <div class="table-responsive">
                                    <table id="tb_item" class="table table-bordered table-head-bg-info">
                                        <thead>
                                            <tr>
                                                <th style="width:30%">Kode Item - Nama Barang</th>
                                                <th style="width:10%">Kategori</th>
                                                <th style="width:5%">Qty</th>
                                                <th style="width:5%">Satuan</th>
                                                <th style="width:10%">Action</th>
                                            </tr>
                                        </thead>
                                        <tbody id="dynamic_field">
                                            @foreach($data['get_list'] as $list)
                                            <tr height="75px">
                                                <td>
                                                    <input type="hidden" name="id_list[]" value="{{ $list->id }}">{!! $list['get_brg']['get_nama_barang']['get_klasifikasi2']['get_klasifikasi1']['code'] !!}{!! $list['get_brg']['get_nama_barang']['get_klasifikasi2']['code'] !!}{!! $list['get_brg']['get_nama_barang']['code'] !!} - {!! $list['get_brg']['get_nama_barang']['name'] !!}
                                                </td>
                                                <td>
                                                    @if($list['kategori'] == 1)
                                                        Alat kerja / Asset
                                                    @else
                                                        Consumable
                                                    @endif
                                                </td>
                                                <td>{!! $list['qty_pengambilan'] !!}</td></td>
                                                <td>{!! $list['get_brg']['get_sat']['nama_satuan'] !!}</td>
                                                <td>
                                                    <a class="btn btn-xs btn-danger" onclick="if(!confirm('Hapus item ini ?')) { return false }" href="{{ route('del_list_peng_new', $list->id)}}">Hapus</a>
                                                    <button type="button" id="{{$list->id}}" class="btn btn-xs btn-warning btn_edit" data-toggle="modal" data-target="#edit_{{$list->id}}">Edit</button>
                                                </td>
                                            </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            <button class="btn btn-success " style="float: right" id="btn_add" data-toggle="modal" data-target="#addRowModal"> Tambah Item </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="modal fade" id="addRowModal" role="dialog" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <form action="{{route('add_list_peng_new')}}" method="post" enctype="multipart/form-data">
                    {{ csrf_field() }}
                    <div class="modal-header no-bd">
                        <h5 class="modal-title">
                            <span class="fw-mediumbold"> Tambah Data</span>
                        </h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-sm-12">
                                <div class="form-group ">
                                    <input type="hidden" name="id_join" value="{{ $data->id }}">
                                    <label for="nama">KODE ITEM - NAMA BARANG</label>
                                    <select name="kode_item" id="kode_item" class="form-control id_nm select2" style="width:100%" required>
                                        <option value="" disabled selected style="font-size:30px">Pilih Barang</option>
                                        @foreach ($brg as $barang)
                                        <option id="barang-{{$barang->id}}" value="{{ $barang->id }}" data-name="{{$barang->name}}" data-satuan="{{$barang['get_sat']['nama_satuan']}}" data-stok="{{$barang['qty_barang']}}" data-last_order="{{$barang['last_order']}}">{{ $barang->kode_item_sku}} - {{ $barang->name}}</option>
                                        @endforeach
                                    </select>
                                </div>
				            </div>
                            <div class="col-sm-12">
                                <div class="form-group ">
                                    <label for="nama">KATEGORI BARANG</label>
                                    <select name="kategori_barang" class="form-control" id="kategori_barang" required>
                                        <option>Pilih Kategori</option>
                                        <option value="1">Alat kerja / Asset</option>
                                        <option value="2">Consumable</option>
                                    </select>
                                </div>
				            </div>
                            <div class="col-sm-6">
                                <div class="form-group ">
                                    <label for="nama">SISA STOK</label>
                                    <input type="number" class="form-control" name="stok" id="stok" autocomplete="off" placeholder="Sisa Stok" min="1" readonly>
                                </div>
				            </div>
                            <div class="col-sm-6">
                                <div class="form-group ">
                                    <label for="nama">QTY PENGAMBILAN</label>
                                    <input type="number" class="form-control" name="qty" autocomplete="off" placeholder="Qty" min="1" required>
                                </div>
				            </div>
                            <div class="col-sm-6">
                                <div class="form-group ">
                                    <label for="nama">SATUAN</label>
                                    <input type="text" class="form-control " style="height:10%" name="satuan" id="satuan" placeholder="Satuan" readonly>
                                </div>
				            </div>
                        </div>
                    </div>
                    <div class="modal-footer no-bd">
                        <button type="submit" class="btn btn-primary" onclick="if(!confirm('Tambah item ini ?')) { return false }">Simpan</button>
                        <button type="button" class="btn btn-danger" data-dismiss="modal">Tutup</button>
                    </div>
                </form>
            </div>
        </div>
    </div>                        
    @foreach($data['get_list'] as $list)
        <div class="modal fade" id="edit_{{$list->id}}" role="dialog" >
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <form action="{{ route('update_list_peng_new', $list->id) }}" method="post" enctype="multipart/form-data">
                        {{ csrf_field() }}
                        {{ method_field('put') }}
                        <div class="modal-header no-bd">
                            <h5 class="modal-title">
                                <span class="fw-mediumbold"> Ubah Data </span>
                            </h5>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        <div class="modal-body">
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <input type="hidden" name="id_list" value="{{ $list->id }}">
                                        <label for="nama_item">KODE ITEM - NAMA BARANG</label><br>
                                        <select name="nama_barang" class="form-control id_nm select2" style="width:100%" id="nama_barang{{ $list->id }}">
                                            <option value="" disabled selected style="font-size:30px">Pilih Barang</option>
                                            @foreach ($brg as $barang)
                                            <option id="barang-{{$barang->id}}" value="{{ $barang->id }}" data-name="{{$barang->name}}" data-satuan="{{$barang['get_sat']['nama_satuan']}}" data-stok="{{$barang['qty_barang']}}" data-last_order="{{$barang['last_order']}}" @if($list->id_barang == $barang['id']) selected @endif>{{ $barang->kode_item_sku}} - {{ $barang->name}}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="col-sm-12">
                                    <div class="form-group ">
                                        <label for="nama">KATEGORI BARANG</label>
                                        <select name="kategori_barang" class="form-control" id="kategori_barang" required>
                                            <option>Pilih Kategori</option>
                                            <option value="1" @if($list->kategori == 1) selected @endif>Alat kerja / Asset</option>
                                            <option value="2" @if($list->kategori == 2) selected @endif>Consumable</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-sm-6">
                                    <div class="form-group">
                                        <label for="nama">SISA STOK</label>
                                        <input type="number" class="form-control" value="{{$list['get_brg']['qty_barang']}}" id="stok{{ $list->id }}" name="stok" autocomplete="off" placeholder="Sisa Stok" min="1" readonly>
                                    </div>
                                </div>
                                <div class="col-sm-6">
                                    <div class="form-group">
                                        <label for="qty_permintaan">QTY PENGAMBILAN</label>
                                        <input type="number" min="1" value="{{ $list->qty_pengambilan }}" class="form-control" id="qty_pengambilan" name="qty_pengambilan">
                                    </div>
                                </div>
                                <div class="col-sm-6">
                                    <div class="form-group">
                                        <label for="sat_item">SATUAN</label>
                                        <input type="text" class="form-control" value="{{$list['get_brg']['get_sat']['nama_satuan']}}" id="sat_item{{ $list->id }}" name="sat_item" readonly>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer no-bd">
                            <button type="submit" class="btn btn-primary" onclick="if (!confirm('Ubah data ini?')) { return false }">Simpan</button>
                            <button type="button" class="btn btn-danger" data-dismiss="modal">Tutup</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    @endforeach
</div>
@endsection
@section('js')
<script>
	$('.select2').select2({
        width: '450px',
        height: '50px'
    });

    $('.select_2').select2({
        width: '320px',
        height: '50px'
    });

    $(document).on('click', '.btn_edit', function() {
        var button_id = $(this).attr("id");
        $('#nama_barang'+button_id).change(function () {
            var ambilSatuanBarang = $("#barang-"+this.value).data('satuan');
            var ambilSisaStok = $("#barang-"+this.value).data('stok');
            $('#sat_item'+button_id).val(ambilSatuanBarang);
            $('#stok'+button_id).val(ambilSisaStok);
        });
    });

    window.onload = function(){
        $("#kode_item").change(function () {
            var ambilSatuan = $("#barang-"+this.value).data('satuan');
            var ambilName = $("#barang-"+this.value).data('name');
            var ambilStok = $("#barang-"+this.value).data('stok');
            $("#satuan").val(ambilSatuan);
            $("#name").val(ambilName);
            $("#stok").val(ambilStok);
        });
    }
    
</script>
@stop