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
                    <br/>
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
                                <button class="btn btn-primary" id="d" type="button" data-toggle="modal" data-target="#addnew"><i class="fa fa-plus"></i> Tambah Item</button>
                                <hr>
                                    <div class="table-responsive">
                                        <table class="table table-striped" id="tb_item">
                                            <thead>
                                                <tr>
                                                    <th style="width:200px">NAMA BARANG</th>
                                                    <th style="width:100px">QTY</th>
                                                    <th style="width:100px">SATUAN</th>
                                                    <th style="width:150px">Action</th>
                                                </tr>
                                            </thead>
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
     <!-- /.modal -->
     <div class="modal fade" id="addnew" role="dialog" aria-labelledby="myModalLabel">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span
                            aria-hidden="true">&times;</span></button>
                    <h4 class="modal-title text-center" id="myModalLabel">Item Barang</h4>
                </div>
                <form id="addForm">
                    {{ csrf_field() }}
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="nama_brg">nama barang</label>
                                    <select name="nama_brg" id="nama_brg" class="form-control select2"
                                        style="width: 100%;">
                                        <option value="">Nama Barang</option>
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label for="qty">jumlah(m2)</label>
                                    <input type="text" autocomplete="off" class="form-control" placeholder="isi qty"
                                        name="qty" id="qty">
                                </div>
                                <div class="form-group">
                                    <label for="satuan">satuan</label>
                                    <select name="satuan" class="form-control" id="satuan">
                                        <option value="" selected> Pilih Satuan</option>
                                        <option value="m2">Meter</option>
                                        <option value="slab">Slab</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-default" data-dismiss="modal"><i class="fa fa-times"></i>
                            Close</button>
                        <button type="submit" class="btn btn-primary"><i class="fa fa-save"></i> Save</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <!-- /.modal -->
    
</div>
<!-- /.content-wrapper -->
@endsection
@section('js')
<script>
$(document).ready(function() {
    
    $('.datepicker').datepicker({
            autoclose: true
        });
    // $('.select2').select2();
    //     window.onload = function(){
    //     $("#id_barang").change(function () {
    //         var ambilSatuan = $("#barang-"+this.value).data('satuan');
    //         $("#satuan").val(ambilSatuan);
    //     });
    // }

    var no_so = $data->id;
    //insert item
    // $('#addForm').on('submit', function(e) {
    //     e.preventDefault();
    //     $.ajaxSetup({
    //         headers: {
    //             'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
    //         }
    //     });
    //     $.ajax({
    //         url: "#",
    //         type: "post",
    //         cache: false,
    //         data: {
    //             '_token': $('input[name=_token]').val(),
    //             nama_brg: $('#nama_brg').val(),
    //             qty: $('#qty').val(),
    //             ukuran: $('#ukuran').val(),
    //             satuan: $('#satuan').val(),
    //             pricelist: $('#pricelist').val(),
    //             disc: $('#disc').val(),
    //             mata_uang: $('#mata_uang').val(),
    //             nett: $('#nett').val(),
    //             total: $('#total').val(),
    //         },
    //         success: function(data) {
    //             if ((data.errors)) {
    //                 console.log('error');
    //             } else {
    //                 $("#addnew .close").click();
    //                 $("#addForm").trigger("reset");
    //                 $('#tb_item').DataTable().ajax.reload();
    //             }
    //         },
    //     });
    // });
    // delete item
    // $(document).on('click', '.delete', function() {
    //     var id = $(this).attr('id');
    //     if (confirm("Are you sure you want to Delete this data?")) {
    //         $.ajax({
    //             url: "#",
    //             mehtod: "get",
    //             data: {
    //                 id: id
    //             },
    //             success: function(data) {
    //                 if ((data.errors)) {
    //                     console.log('error');
    //                 } else {
    //                     $("#addnew .close").click();
    //                     $('#tb_item').DataTable().ajax.reload();
    //                 }
    //             }
    //         })
    //     } else {
    //         return false;
    //     }
    // });
    // show item
    $('#tb_item').DataTable({
        "processing": true,
        "serverSide": true,
        "responsive": true,
        "info": false,
        "paginate": false,
        mehtod: "post",
        "ajax": {
            "url": '../../data/item_list_edit/'+no_so
        },
        "datatype": "json",
        "deferRender": true,
        "columns": [{
                data: 'get_brg.nama_barang'
            },
            {
                data: 'qty_permintaan'
            },
            {
                data: 'satuan'
            }
        ]
    });
console.log(data)
    $('#submit_so').click(function() {
        //console.log('ok');
        $("#soForm").submit();
    });
});
</script>
@stop