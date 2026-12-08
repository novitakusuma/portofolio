@extends('layouts.master')
@section('content')
<div class="main-panel">
    <div class="content">
        <div class="page-inner">
			<div class="page-header">
				<h4 class="page-title">Pergantian Barang</h4>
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
						<a href="#">Pergantian Barang</a>
					</li>
					<li class="separator">
						<i class="flaticon-right-arrow"></i>
					</li>
					<li class="nav-item">
						<a href="{!! route('pergantian_new.create') !!}">Form Pergantian</a>
					</li>
				</ul>
			</div>
            <div class="row">
				<div class="col-md-12">
                    <div class="card">
                        <div class="card-header">
                            <h4>Form Pergantian Barang</h4>
                        </div>
                        <form role="form" action="{{ route('pergantian_new.store') }}" method="post" enctype="multipart/form-data">
                            {{ csrf_field() }}
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="username">Dibuat Oleh</label>
                                            <input type="text" class="form-control" name="dibuat_oleh" value="{!! Auth::user()->name !!}" readonly>
                                        </div>
                                        <div class="form-group">
                                            <label>Tanggal Pergantian</label>
                                            <span class="text-red" style="font-size:8pt;color:red"> *harus di isi</span>
                                            <input type="date" class="form-control" name="tgl_pergantian" required>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="keterangan">Keterangan</label>
                                            <textarea colspan="3" class="form-control" name="keterangan" placeholder="Keterangan"></textarea>
                                        </div>
                                    </div>
                                </div>
                                <br> 
                                <hr>
                                <br>
                                <div class="table-responsive">
                                    <table id="tb_item" class="table table-bordered table-head-bg-info">
                                        <thead>
                                            <tr>
                                                <th style="width:15%">Nomor SKU</th>
                                                <th style="width:25%">Nama Barang</th>
                                                <th style="width:20%">Keterangan Kondisi</th>
                                                <th style="width:15%">Foto Kondisi</th>
                                                <th style="width:10%">Action</th>
                                            </tr>
                                        </thead>
                                        <tbody id="dynamic_field">
                                            <tr height="75px">
                                                <td>
                                                    <select name="id_sku[]" id="id_sku" class="form-control id_nm select2" style="width:100%" required>
                                                        <option value="" disabled selected style="font-size:30px">Pilih Nomor SKU</option>
                                                        @foreach ($skus as $sku)
                                                        <option id="sku-{{$sku->id}}" value="{{ $sku->id }}" data-nama="{{$sku['get_brg']['get_nama_barang']['name']}}">{{ $sku->kode_sku}}</option>
                                                        @endforeach
                                                    </select>
                                                </td>
                                                <td><input type="text" class="form-control" name="nama_barang[]" id="nama_barang" autocomplete="off" placeholder="Nama Barang" readonly></td>
                                                <td><textarea class="form-control" name="kondisi[]" placeholder="Kondisi Barang"></textarea></td>
                                                <td><input type="file" class="form-control" name="gambar[]" id="gambar"></td>
                                                <td><button type="button" name="addnew" id="addnew" class="btn btn-success btn-round ml-auto btn-sm" >+</button></td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                                <button type="submit" class="btn btn-primary" style="float: right" onclick="if (!confirm('Buat permintaan barang baru?')) { return false }">Simpan</button>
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
        width: '350px',
        height: '50px'
    });

    $('.select_2').select2({
        width: '320px',
        height: '50px'
    });

    window.onload = function(){
        $("#id_sku").change(function () {
            var ambilName = $("#sku-"+this.value).data('nama');
            $("#nama_barang").val(ambilName);
        });
    }

    $(document).ready(function() {
        var i = 0;
        $('#addnew').click(function() {
            i++;
            var json = <?php echo $skus ?>;
            $('#dynamic_field').append('<tr id="row'+i+'" height="75px"><td><select name="id_sku['+i+']" id="id_sku'+i+'" class="form-control id_nm celect2" style="width:100%" required><option value="" disabled selected style="font-size:30px">Pilih Nomor SKU</option></select></td><td><input type="text" class="form-control" name="nama_barang['+i+']" id="nama_barang'+i+'" autocomplete="off" placeholder="Nama Barang" readonly></td><td><textarea class="form-control" name="kondisi[]" placeholder="Kondisi Barang"></textarea></td><td><input type="file" class="form-control" name="gambar[]" id="gambar"></td><td><button type="button" name="remove" id="'+i+'" class="btn btn-danger btn-round ml-auto btn-sm btn_remove">x</button></td></tr>');
            $(".celect2").select2({
                width: '350px',
                height: '50px'
            });
            var select = $(".celect2").attr("name", "id_sku[]");
            $.each(json,function(index,json){
                select.append($("<option></option>").attr("value", json.id).text(json.kode_sku));
                $('#id_sku'+index).on('change', function (e) {
                    var ambilnam = $("#sku-"+this.value).data("nama");
                    $("#nama_barang"+index).val(ambilnam);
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