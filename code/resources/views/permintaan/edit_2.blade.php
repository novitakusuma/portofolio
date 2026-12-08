@extends('layouts.master')

@section('content')
{{Session::has('message')}}
<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
        <h1>
            Data Permintaan Barang
        </h1>
    </section>

    <!-- Main content -->
    <section class="content">
        <!-- Default box -->
        <div class="box">
            <div class="box-header with-border">
                <h3 class="box-title">Tabel Data Permintaan</h3>
                <div class="box-tools pull-right">
                    <button type="button" class="btn btn-box-tool" data-widget="collapse" data-toggle="tooltip"
                        title="Collapse">
                        <i class="fa fa-minus"></i>
                    </button>
                    <button type="button" class="btn btn-box-tool" data-widget="remove" data-toggle="tooltip"
                        title="Remove">
                        <i class="fa fa-times">
                        </i>
                    </button>
                </div>
                @if($errors->any())
                <div class="alert alert-danger">
                    <strong>Whoops!</strong> There were some problems with your input.
                    <br />
                    <ul>
                        @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
                @endif
            </div>
            <div class="box-body">
                <form role="form" action="{{ route('satuan.update', $data->id) }}" method="post">
                    <div class="modal-body">
                        <!-- form start -->
                        {{ csrf_field() }}
                        {{ method_field('put') }}
                        <div class="box-body"> 
                            <div class="row">
                            <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="username">DIBUAT OLEH</label>
                                        <input type="text" class="form-control" name="dibuat_oleh" value="{!! Auth::user()->name !!}" readonly>
                                    </div>
                                    <div class="form-group">
                                        <label>TANGGAL PERMINTAAN</label>
                                        <span class="text-red" style="font-size:8pt"> *harus di isi</span>
                                        <div class="input-group date">
                                            <div class="input-group-addon">
                                                <i class="fa fa-calendar"></i>
                                            </div>
                                            <input autocomplete="off" type="text" data-date-format="dd/mm/yyyy" class="form-control pull-right datepicker" placeholder="dd/mm/yyyy" name="tgl_permintaan" required value="{!! Carbon\Carbon::parse($data->tgl_permintaan)->format('d/m/Y') !!}">
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="name">DIMINTA OLEH</label>
                                        <span class="text-red" style="font-size:8pt"> *harus di isi</span>
                                        <input required value="{!! $data->diminta_oleh !!}" autocomplete="off" type="text" class="form-control" placeholder="isi diminta oleh" name="diminta_oleh">
                                    </div>
                                    <div class="form-group">
                                        <label for="name">DEPARTEMEN YANG MINTA</label>
                                        <span class="text-red" style="font-size:8pt"> *harus di isi</span>
                                        <input required value="{!! $data->departemen !!}" autocomplete="off" type="text" class="form-control" placeholder="isi departemen yang minta" name="departemen">
                                    </div>
                                </div>
                                <div class="col-md-12">
                                <h4>ITEM LIST BARANG</h4>
                                <button type="button" name="addnew" id="addnew" class="btn btn-sm btn-success pull-right">Tambah List</button>
                                <hr>
                                    <div class="table-responsive">
                                        <table class="table table-striped" id="tb_item">
                                            <thead>
                                                <tr>
                                                    <th>NAMA BARANG</th>
                                                    <th style="width:100px">QTY</th>
                                                    <th style="width:100px">SATUAN</th>
                                                    <th style="width:100px">Action</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach($data->get_list as $edit_list)
                                                <tr >
                                                    <td>
                                                        <select name="id_barang[]" id="id_barang" class="form-control select2" style="width:100%">
                                                            <option value="" disabled selected>Pilih Barang</option>
                                                            @foreach ($brg as $barang)
                                                            <option id="barang-{{$barang->id}}" value="{{ $barang->id }}" data-nama_barang="{{$barang->nama_barang}}" data-satuan="{{$barang['get_sat']['nama_satuan']}}" @if($edit_list->id_barang == $barang->id) selected @endif>{{ $barang->nama_barang}}</option>
                                                            @endforeach
                                                        </select>
                                                    </td>
                                                    <td><input type="number" class="form-control" name="qty[]" autocomplete="off" value="{!! $edit_list->qty_permintaan !!}"></td>
                                                    <td><input type="text" class="form-control" name="satuan[]" id="satuan" readonly></td>
                                                    <td><button class="btn btn-xs btn-danger" onclick="#"><i class="fa fa-fw fa-close"></i></button></td>
                                                </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- /.box-body -->
                    </div>
                    <div class="modal-footer">
                        <button type="submit" class="btn btn-primary" onclick="if (!confirm('edit satuan ini ?')) { return false }">Simpan</button>
                    </div>
                </form>
            </div>
            <!-- /.box-body -->
        </div>
        <!-- /.box -->

    </section>
    <!-- /.content -->
    
</div>
<!-- /.content-wrapper -->
@endsection
@section('js')
<script>
$('.datepicker').datepicker({
        autoclose: true
    });
$('.select2').select2();
    window.onload = function(){
        $("#id_barang").change(function () {
            var ambilSatuan = $("#barang-"+this.value).data('satuan');
            $("#satuan").val(ambilSatuan);
        });
    }

    $(document).ready(function() {
        var i = 1;
        $('#addnew').click(function() {
            var json = <?php echo $brg ?>;
            console.log(json);
            i++;
            $('#dynamic_field').append('<tr id="row'+i+'"><td><select name="id_barang[]" id="id_barang'+i+'" class="form-control celect" style="width:100%"><option value="" disabled selected>Pilih Barang</option></select></td><td><input type="number" class="form-control" name="qty[]" autocomplete="off"></td><td><input type="text" class="form-control" name="satuan[]" id="satuan'+i+'" readonly></td><td><button type="button" name="remove" id="'+i+'" class="btn btn-danger btn_remove">Hapus List</button></td></tr>');
            $(".celect").select2();
            var select = $(".celect").attr("name", "id_barang[]");
            $.each(json,function(index,json){
                select.append($("<option></option>").attr("value", json.id).text(json.nama_barang));
                $('#id_barang'+i).on('change', function (e) {
                    var ambilsat = $("#barang-"+this.value).data("satuan");
                    console.log(ambilsat);
                    $("#satuan"+i).val(ambilsat);
                });
            });
        });
        $(document).on('click', '.btn_remove', function() {
            var button_id = $(this).attr("id");
            $('#row' + button_id + '').remove();
        });
    });
</script>
@stop