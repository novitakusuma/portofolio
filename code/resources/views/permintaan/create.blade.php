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
                        <form role="form" action="{{ route('permintaan.store') }}" method="post" enctype="multipart/form-data">
                            {{ csrf_field() }}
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
                                            <input type="date" class="form-control" name="tgl_permintaan" required>
                                        </div>
                                        <div class="form-group">
                                            <label for="name">Departemen Yang Minta</label>
                                            <span class="text-red" style="font-size:8pt;color:red"> *harus di isi</span>
                                            <input required autocomplete="off" type="text" class="form-control" placeholder="Isi Departemen" name="departemen">
                                        </div>
                                        <div class="form-group">
                                            <label for="username">File Attachment</label>
                                            <input type="file" class="form-control" name="file_upload">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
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
                                            <label for="urgensi">Urgensi Permintaan</label>
                                            <span class="text-red" style="font-size:8pt;color:red"> *harus di isi</span>
                                            <select name="urgensi" class="form-control" id="urgensi" required>
                                                <option>Pilih Urgensi</option>
                                                <option value="1">Tidak Urgent</option>
                                                <option value="2">Urgent</option>
                                                <option value="3">Sangat Urgent</option>
                                            </select>
                                        </div>
                                        <div class="form-group">
                                            <label for="name">Diminta Oleh</label>
                                            <span class="text-red" style="font-size:8pt;color:red"> *harus di isi</span>
                                            <input required autocomplete="off" type="text" class="form-control" placeholder="isi diminta oleh" name="diminta_oleh" required>
                                        </div>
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
                                                <th>Nama Barang</th>
                                                <th style="width:25%">Spesifikasi</th>
                                                <th style="width:13%">Qty</th>
                                                <th style="width:12%">Satuan</th>
                                                <th style="width:35%">Gambar</th>
                                                <th>Action</th>
                                            </tr>
                                        </thead>
                                        <tbody id="dynamic_field">
                                            <tr height="75px">
                                                <td>
                                                    <select name="id_barang[]" id="id_barang" class="form-control id_nm select2" style="width:100%" required>
                                                        <option value="" disabled selected style="font-size:30px">Pilih Barang</option>
                                                        @foreach ($brg as $barang)
                                                        <option id="barang-{{$barang->id}}" value="{{ $barang->id }}" data-nama_barang="{{$barang->nama_barang}}" data-satuan="{{$barang['get_sat']['nama_satuan']}}" data-stok="{{$barang['qty_barang']}}" data-last_order="{{$barang['last_order']}}">{{ $barang->nama_barang}}</option>
                                                        @endforeach
                                                    </select>
                                                </td>
                                                <td><textarea class="form-control" name="spesifikasi[]" placeholder="Spesifikasi"></textarea></td>
                                                <td><input type="number" class="form-control" name="qty[]" autocomplete="off" placeholder="Qty" min="1" required></td>
                                                <td><input type="text" class="form-control " style="height:10%" name="satuan[]" id="satuan" placeholder="Satuan" readonly></td>
                                                <td><input type="file" class="form-control" name="gambar[]" id="gambar"></td>
                                                <td><button type="button" name="addnew" id="addnew" class="btn btn-success btn-round ml-auto btn-sm" >Tambah List</button></td>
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
        width: '400px',
        height: '50px'
    });

    // $('.select2-container .select2-selection').css('height', '50px');

    window.onload = function(){
        $("#id_barang").change(function () {
            var ambilSatuan = $("#barang-"+this.value).data('satuan');
            $("#satuan").val(ambilSatuan);
        });
    }

    $(document).ready(function() {
        var i = 0;
        $('#addnew').click(function() {
            i++;
            var json = <?php echo $brg ?>;
            $('#dynamic_field').append('<tr id="row'+i+'" height="75px"><td><select name="id_barang['+i+']" id="id_barang'+i+'" class="form-control celect2" style="width:100%"><option value="" disabled selected>Pilih Barang</option></select></td><td><textarea colspan="3" class="form-control" name="spesifikasi[]" placeholder="Spesifikasi"></textarea></td><td><input type="number" class="form-control" name="qty[]" min="1" placeholder="Qty" autocomplete="off"></td><td><input type="text" class="form-control" name="satuan['+i+']" placeholder="Satuan" id="satuan'+i+'" readonly></td><td><input type="file" class="form-control" name="gambar['+i+']" id="gambar'+i+'"></td><td><button type="button" name="remove" id="'+i+'" class="btn btn-danger btn-round ml-auto btn-sm btn_remove">Hapus List</button></td></tr>');
            $(".celect2").select2({
                width: '400px',
                height: '50px'
            });
            var select = $(".celect2").attr("name", "id_barang[]");
            $.each(json,function(index,json){
                select.append($("<option></option>").attr("value", json.id).text(json.nama_barang));
                $('#id_barang'+index).on('change', function (e) {
                    var ambilsat = $("#barang-"+this.value).data("satuan");
                    $("#satuan"+index).val(ambilsat);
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