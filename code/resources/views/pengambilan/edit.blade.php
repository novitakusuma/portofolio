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
						<a href="{!! route('pengambilan.index') !!}">Pengambilan Barang</a>
					</li>
					<li class="separator">
						<i class="flaticon-right-arrow"></i>
					</li>
					<li class="nav-item">
						<a href="#">Form Pengambilan Barang</a>
					</li>
				</ul>
			</div>
            <div class="row">
				<div class="col-md-12">
                    <div class="card">
                        <div class="card-header">
                            <h4>Form Pengambilan Barang</h4>
                        </div>
                        <form role="form" action="{{ route('pengambilan.update', $data->id) }}" method="post">
                            {{ csrf_field() }}
							{{ method_field('put') }}
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="username">Dibuat Oleh</label>
                                            <input type="text" class="form-control" name="dibuat_oleh" value="{!! Auth::user()->name !!}" readonly>
                                        </div>
                                        <div class="form-group">
                                            <label>Tanggal Permintaan</label>
                                            <span class="text-red" style="font-size:8pt;color:red"> *harus di isi</span>
                                            <input type="date" class="form-control" name="tgl_pengambilan"  value="{!! $data->tgl_pengambilan !!}" required>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="username">Diminta Oleh</label>
                                            <span class="text-red" style="font-size:8pt"> *harus di isi</span>
                                            <input required value="{!! $data->diminta_oleh !!}" autocomplete="off" type="text" class="form-control" placeholder="isi diminta oleh" name="diminta_oleh">
                                        </div>
                                        <div class="form-group">
                                            <label>Departemen</label>
                                            <span class="text-red" style="font-size:8pt;color:red"> *harus di isi</span>
                                            <input required value="{!! $data->departemen !!}" autocomplete="off" type="text" class="form-control" placeholder="isi departemen yang minta" name="departemen">
                                        </div>
                                    </div>
                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <label for="username">Keterangan</label>
                                            <textarea colspan="3" class="form-control" name="keterangan" placeholder="Keterangan">{{$data['keterangan']}}</textarea>
                                        </div>
                                    </div>
                                </div>
                                <br>
                                <hr>
                                <button type="button" name="addnew" id="addnew" class="btn btn-primary btn-round ml-auto btn-sm">Tambah List</button>
                                <br>
                                <br>
                                <div class="table-responsive">
									<table id="tb_item" class="table table-bordered table-head-bg-info">
                                        <thead>
                                            <tr>
                                                <th>Nama Barang</th>
                                                <th style="width:15%">Stok</th>
                                                <th style="width:15%">Qty</th>
                                                <th style="width:20%">Satuan</th>
                                                <th>Action</th>
                                            </tr>
                                        </thead>
                                        <tbody id="dynamic_field">
                                            @foreach($data->get_list as $edit_list)
                                                <tr height="75px">
                                                    <td>
                                                        <input type="hidden" name="id_list[]" value="{{ $edit_list->id }}">
                                                        <select name="id_barang[]" id="id_barang" class="form-control id_nm select2" style="width:100%" required>
                                                            <option value="" disabled selected style="font-size:30px">Pilih Barang</option>
                                                            @foreach ($brg as $barang)
                                                            <option id="barang-{{$barang->id}}" value="{{ $barang->id }}" data-nama_barang="{{$barang->nama_barang}}" data-satuan="{{$barang['get_sat']['nama_satuan']}}" data-stok="{{$barang['qty_barang']}}" @if($edit_list->id_barang == $barang->id) selected @endif>{{ $barang->nama_barang}}</option>
                                                            @endforeach
                                                        </select>
                                                    </td>
                                                    <td><input type="number" class="form-control " style="height:10%" name="stok[]" value="{{$edit_list->get_brg->qty_barang}}" id="stok" placeholder="Sisa Stok" readonly></td>
                                                    <td><input type="number" class="form-control" name="qty[]" autocomplete="off" value="{{$edit_list->qty_pengambilan}}" placeholder="Qty" min="1" required></td>
                                                    <td><input type="text" class="form-control " style="height:10%" name="satuan[]" value="{{$edit_list->sat_item}}" id="satuan" placeholder="Satuan" readonly></td>
                                                    <td><a class="btn btn-xs btn-danger" onclick="if(!confirm('hapus item ini ?')) { return false }" href="{{ route('del_list_peng', $edit_list->id)}}">Hapus List</a></td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                                <button type="submit" class="btn btn-primary" style="float: right" onclick="if (!confirm('Edit pengambilan barang ini?')) { return false }">Simpan</button>
                                <br><br>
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
	$('.select2').select2({
        width: '600px',
        height: '50px'
    });

    window.onload = function(){
        $("#id_barang").change(function () {
            var ambilSatuan = $("#barang-"+this.value).data('satuan');
            var ambilStok = $("#barang-"+this.value).data('stok');
            $("#satuan").val(ambilSatuan);
            $("#stok").val(ambilStok);
        });
    }

    $(document).ready(function() {
        var i = 0;
        $('#addnew').click(function() {
            i++;
            var json = <?php echo $brg ?>;
            $('#dynamic_field').append('<tr id="row'+i+'"><td><select name="id_barang[]" id="id_barang'+i+'" class="form-control celect" style="width:100%"><option value="" disabled selected>Pilih Barang</option></select></td><td><input type="number" class="form-control" style="height:10%" name="stok[]" id="stok'+i+'" placeholder="Sisa Stok" readonly></td><td><input required type="number" class="form-control" name="qty[]" autocomplete="off" min="1"></td><td><input type="text" class="form-control" name="satuan[]" id="satuan'+i+'" readonly></td><td><a class="btn btn-xs btn-danger btn_remove" name="remove" id="'+i+'">Hapus List </a></td></tr>');
            
            $(".celect").select2();
            var select = $(".celect").attr("name", "id_barang[]");
            $.each(json,function(index,json){
                select.append($("<option></option>").attr("value", json.id).text(json.nama_barang));
                $('#id_barang'+index).on('change', function (e) {
                    var ambilsat = $("#barang-"+this.value).data("satuan");
                    var ambilstok = $("#barang-"+this.value).data('stok');
                    $("#satuan"+index).val(ambilsat);
                    $("#stok"+index).val(ambilstok);
                });
            });
        });
        $(document).on('click', '.btn_remove', function() {
            var button_id = $(this).attr("id");
            i--;
            $('#row' + button_id + '').remove();
        });
    });
</script>
@stop