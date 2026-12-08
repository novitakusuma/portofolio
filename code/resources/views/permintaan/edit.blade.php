@extends('layouts.master')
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
						<a href="{!! route('permintaan.create') !!}">Form Permintaan</a>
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
                            <form role="form" action="{{ route('permintaan.update', $data->id) }}" method="post" enctype="multipart/form-data">
                                {{ csrf_field() }}
                                {{ method_field('put') }}
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="username">Dibuat Oleh</label>
                                            <input type="text" class="form-control" name="dibuat_oleh" value="{!! Auth::user()->name !!}" readonly>
                                        </div>
                                        <div class="form-group">
                                            <label>Tanggal Permintaan</label>
                                            <span class="text-red" style="font-size:8pt;color:red"> *harus di isi</span>
                                            <input type="date" class="form-control" name="tgl_permintaan"  value="{!! $data->tgl_permintaan !!}" required>
                                        </div>
                                        <div class="form-group">
                                            <label for="name">Departemen Yang Minta</label>
                                            <span class="text-red" style="font-size:8pt;color:red"> *harus di isi</span>
                                            <input required value="{!! $data->departemen !!}" autocomplete="off" type="text" class="form-control" placeholder="isi departemen yang minta" name="departemen">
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
                                            <label for="name">Jenis Permintaan</label>
                                            <span class="text-red" style="font-size:8pt;color:red"> *harus di isi</span>
                                            <select name="jenis_kat" class="form-control" id="jenis_kat" required>
                                                <option value="0" @if($data->jenis_kat == 0) selected @endif>LOKAL</option>
                                                <option value="2" @if($data->jenis_kat == 2) selected @endif>IMPORT</option>
                                                <option value="1" @if($data->jenis_kat == 1) selected @endif>IMPORT & LOKAL</option>
                                            </select>
                                        </div>
                                        <div class="form-group">
                                            <label for="urgensi">Urgensi Permintaan</label>
                                            <span class="text-red" style="font-size:8pt;color:red"> *harus di isi</span>
                                            <select name="urgensi" class="form-control" id="urgensi">
                                                <option value="1" @if($data->urgensi == 1) selected @endif>Tidak Urgent</option>
                                                <option value="2" @if($data->urgensi == 2) selected @endif>Urgent</option>
                                                <option value="3" @if($data->urgensi == 3) selected @endif>Sangat Urgent</option>
                                            </select>
                                        </div>
                                        <div class="form-group">
                                            <label for="name">Diminta Oleh</label>
                                            <span class="text-red" style="font-size:8pt;color:red"> *harus di isi</span>
                                            <input required value="{!! $data->diminta_oleh !!}" autocomplete="off" type="text" class="form-control" placeholder="isi diminta oleh" name="diminta_oleh">
                                        </div>
                                        <div class="form-group">
                                            <label for="keterangan">Keterangan</label>
                                            <textarea colspan="3" class="form-control" name="keterangan" placeholder="Keterangan">{!! $data['keterangan'] !!}</textarea>
                                        </div>
                                    </div>
                                </div>
                                <br>
                                <button type="submit" class="btn btn-primary" style="float: right" onclick="if (!confirm('Edit permintaan barang ini?')) { return false }">Simpan</button>
                                <br>
                                <br>
                                <br>
                                <hr>
                                <br>
                                <div class="table-responsive">
                                    <table id="tb_item" class="table table-bordered table-head-bg-info">
                                        <thead>
                                            <tr>
                                                <th style="width:35%">Nama Barang</th>
                                                <th style="width:25%">Spesifikasi</th>
                                                <th style="width:5%">Qty</th>
                                                <th style="width:5%">Satuan</th>
                                                <th style="width:15%">Gambar</th>
                                                <th style="width:15%">Action</th>
                                            </tr>
                                        </thead>
                                        <tbody id="dynamic_field">
                                            @foreach($data['get_list'] as $list)
                                            <tr>
                                                <td><input type="hidden" name="id_list[]" value="{{ $list->id }}">{!! $list['get_brg']['nama_barang'] !!} </td>
                                                <td>{!! $list['spesifikasi'] !!}</td>
                                                <td>{!! $list['qty_permintaan'] !!}</td>
                                                <td>{!! $list['sat_item'] !!}</td>
                                                <td>
                                                    @if($list['gambar'] != null) 
                                                        <a href="{{ url($list['gambar']) }}">Preview file</a>
                                                    @else
                                                        Gambar tidak tersedia 
                                                    @endif
                                                </td>
                                                <td>
                                                    <a class="btn btn-xs btn-danger" onclick="if(!confirm('Hapus item ini ?')) { return false }" href="{{ route('delete_list', $list->id)}}">Hapus</a>
                                                    <button type="button" id="{{$list->id}}" class="btn btn-xs btn-warning btn_edit" data-toggle="modal" data-target="#edit_{{$list->id}}">Edit</button>
                                                </td>
                                            </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </form>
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
                <form action="{{route('add_list')}}" method="post" enctype="multipart/form-data">
                    {{ csrf_field() }}
                    <div class="modal-header no-bd">
                        <h5 class="modal-title">
                            <span class="fw-mediumbold"> TAMBAH DATA</span>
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
                                    <label for="nama">NAMA BARANG</label>
                                    <select name="add_id_barang" id="add_id_barang" class="form-control id_nm select2" style="width:100%" required>
                                        <option value="" disabled selected style="font-size:30px">Pilih Barang</option>
                                        @foreach ($brgs as $barang)
                                        <option id="barang-{{$barang->id}}" value="{{ $barang->id }}" data-nama_barang="{{$barang->nama_barang}}" data-satuan="{{$barang['get_sat']['nama_satuan']}}" data-stok="{{$barang['qty_barang']}}" data-last_order="{{$barang['last_order']}}">{{ $barang->nama_barang}}</option>
                                        @endforeach
                                    </select>
                                </div>
				            </div>
                            <div class="col-sm-12">
                                <div class="form-group ">
                                    <label for="nama">SPESIFIKASI</label>
                                    <textarea class="form-control" name="add_spesifikasi" placeholder="Spesifikasi"></textarea>
                                </div>
				            </div>
                            <div class="col-sm-12">
                                <div class="form-group ">
                                    <label for="nama">QTY PERMINTAAN</label>
                                    <input type="number" class="form-control" name="add_qty" autocomplete="off" placeholder="Qty" min="1" required>
                                </div>
				            </div>
                            <div class="col-sm-12">
                                <div class="form-group ">
                                    <label for="nama">SATUAN</label>
                                    <input type="text" class="form-control " style="height:10%" name="add_satuan" id="add_satuan" placeholder="Satuan" readonly>
                                </div>
				            </div>
                            <div class="col-sm-12">
                                <div class="form-group ">
                                    <label for="nama">GAMBAR</label>
                                    <input type="file" class="form-control" name="add_gambar">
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
                    <form action="{{ route('update_list', $list->id) }}" method="post" enctype="multipart/form-data">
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
                                        <label for="nama_item">Nama Barang</label><br>
                                        <select name="nama_barang" class="form-control select2" id="nama_barang{{ $list->id }}">
                                            <option value="">Pilih Barang</option>
                                            @foreach($brgs as $dt)
                                                <option id="barang-{{$dt->id}}" value="{{ $dt->id }}" data-satuan="{{$dt['get_sat']['nama_satuan']}}" @if($list->id_barang == $dt->id) selected @endif>{{ $dt->nama_barang }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="form-group">
                                        <label for="qty_permintaan">Qty Permintaan</label>
                                        <input type="number" min="1" value="{{ $list->qty_permintaan }}" class="form-control" id="qty_permintaan" name="qty_permintaan">
                                    </div>
                                    <div class="form-group">
                                        <label for="spesifikasi">Spesifikasi</label>
                                        <textarea colspan="3" class="form-control" id="spesifikasi" name="spesifikasi" placeholder="spesifikasi">{{$list['spesifikasi']}}</textarea>
                                    </div>
                                    <div class="form-group">
                                        <label for="sat_item">Satuan</label>
                                        <input type="text" class="form-control" value="{{ $list->sat_item }}" id="sat_item{{ $list->id }}" name="sat_item">
                                    </div>
                                    <div class="form-group">
                                        <label for="gambar">Gambar</label>
                                        <input type="file" class="form-control" id="gambar" name="gambar">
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

    $(document).on('click', '.btn_edit', function() {
        var button_id = $(this).attr("id");
        $('#nama_barang'+button_id).change(function () {
            var ambilSatuanBarang = $("#barang-"+this.value).data('satuan');
            $('#sat_item'+button_id).val(ambilSatuanBarang);
        });
    });

    window.onload = function(){
        $("#add_id_barang").change(function () {
            var ambilSatuanBrg = $("#barang-"+this.value).data('satuan');
            $("#add_satuan").val(ambilSatuanBrg);
        });
    };
    
</script>
@stop