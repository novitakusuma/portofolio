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
						<a href="{!! route('pengambilan.create') !!}">Form Pengambilan</a>
					</li>
				</ul>
			</div>
            <div class="row">
				<div class="col-md-12">
                    <div class="card">
                        <div class="card-header">
                            <h4>Form Pengambilan Barang</h4>
                        </div>
                        <form role="form" action="{{ route('pengambilan_new.store') }}" method="post" enctype="multipart/form-data">
                            {{ csrf_field() }}
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="username">Dibuat Oleh</label>
                                            <input type="text" class="form-control" name="dibuat_oleh" value="{!! Auth::user()->name !!}" readonly>
                                        </div>
                                        <div class="form-group">
                                            <label>Tanggal Pengambilan</label>
                                            <span class="text-red" style="font-size:8pt;color:red"> *harus di isi</span>
                                            <input type="date" class="form-control" name="tgl_pengambilan" required>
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
                                                        <option value="{{ $kode['id'] }}">{{ $kode['code'] }}</option>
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
                                                        <option value="{{ $ppic_['id'] }}">{{ $ppic_['nama'] }}</option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                            </div>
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
                                                <th style="width:35%">Kode Item - Nama Barang</th>
                                                <th style="width:15%">Kategori</th>
                                                <th style="width:15%">Sisa Stok</th>
                                                <th style="width:15%">Qty</th>
                                                <th style="width:15%">Satuan</th>
                                                <th style="width:10%">Action</th>
                                            </tr>
                                        </thead>
                                        <tbody id="dynamic_field">
                                            <tr height="75px">
                                                <td>
                                                    <select name="kode_item[]" id="kode_item" class="form-control id_nm select2" style="width:100%" required>
                                                        <option value="" disabled selected style="font-size:30px">Pilih Barang</option>
                                                        @foreach ($brg as $barang)
                                                        <option id="barang-{{$barang->id}}" value="{{ $barang->id }}" data-name="{{$barang->name}}" data-satuan="{{$barang['get_sat']['nama_satuan']}}" data-stok="{{$barang['qty_barang']}}" data-last_order="{{$barang['last_order']}}">{{ $barang->kode_item_sku}} - {{ $barang->name}}</option>
                                                        @endforeach
                                                    </select>
                                                </td>
                                                <td>
                                                    <select name="kategori_barang[]" class="form-control" id="kategori_barang" required>
                                                        <option>Pilih Kategori</option>
                                                        <option value="1">Alat kerja / Asset</option>
                                                        <option value="2">Consumable</option>
                                                    </select>
                                                </td>
                                                <td><input type="number" class="form-control" name="stok[]" id="stok" autocomplete="off" placeholder="Sisa Stok" min="1" readonly></td>
                                                <td><input type="number" class="form-control" name="qty[]" autocomplete="off" placeholder="Qty" min="1" required></td>
                                                <td><input type="text" class="form-control " style="height:10%" name="satuan[]" id="satuan" placeholder="Satuan" readonly></td>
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
        width: '550px',
        height: '50px'
    });

    $('.select_2').select2({
        width: '320px',
        height: '50px'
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

    $(document).ready(function() {
        var i = 0;
        $('#addnew').click(function() {
            i++;
            var json = <?php echo $brg ?>;
            $('#dynamic_field').append('<tr id="row'+i+'" height="75px"><td><select name="kode_item['+i+']" id="kode_item'+i+'" class="form-control celect2" style="width:100%"><option value="" disabled selected>Pilih Barang</option></select></td><td><select name="kategori_barang[]" class="form-control" id="kategori_barang" required><option>Pilih Kategori</option><option value="1">Alat kerja / Asset</option><option value="2">Consumable</option></select></td><td><input type="number" class="form-control" name="stok['+i+']" id="stok'+i+'" autocomplete="off" placeholder="Sisa Stok" min="1" readonly></td><td><input type="number" class="form-control" name="qty[]" min="1" placeholder="Qty" autocomplete="off"></td><td><input type="text" class="form-control" name="satuan['+i+']" placeholder="Satuan" id="satuan'+i+'" readonly></td><td><button type="button" name="remove" id="'+i+'" class="btn btn-danger btn-round ml-auto btn-sm btn_remove">x</button></td></tr>');
            $(".celect2").select2({
                width: '550px',
                height: '50px'
            });
            var select = $(".celect2").attr("name", "kode_item[]");
            $.each(json,function(index,json){
                select.append($("<option></option>").attr("value", json.id).text(json.kode_item_sku + " - " + json.name));
                $('#kode_item'+index).on('change', function (e) {
                    var ambilsat = $("#barang-"+this.value).data("satuan");
                    var ambilnam = $("#barang-"+this.value).data("name");
                    var ambilsto = $("#barang-"+this.value).data("stok");
                    $("#satuan"+index).val(ambilsat);
                    $("#name"+index).val(ambilnam);
                    $("#stok"+index).val(ambilsto);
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