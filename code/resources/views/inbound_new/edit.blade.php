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
                <form role="form" action="{{ route('inbound_post', $data->id) }}" method="post">
                    <div class="modal-body">
                        <!-- form start -->
                        {{ csrf_field() }}
                        {{ method_field('put') }}
                        <div class="box-body"> 
                            <div class="row">
                            <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="username">DIBUAT OLEH :</label>
                                        <input type="text" class="form-control" name="dibuat_oleh" value="{!! Auth::user()->name !!}" readonly>
                                    </div>
                                    <div class="form-group">
                                        <label>TANGGAL PERMINTAAN :</label>
                                        <div class="input-group date">
                                            <div class="input-group-addon">
                                                <i class="fa fa-calendar"></i>
                                            </div>
                                            <input autocomplete="off" type="text" data-date-format="dd/mm/yyyy" class="form-control pull-right datepicker" placeholder="dd/mm/yyyy" name="tgl_permintaan" required value="{!! Carbon\Carbon::parse($data->tgl_permintaan)->format('d/m/Y') !!}" readonly>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="name">DIMINTA OLEH :</label>
                                        <input required value="{!! $data->diminta_oleh !!}" autocomplete="off" type="text" class="form-control" placeholder="isi diminta oleh" name="diminta_oleh" readonly>
                                    </div>
                                    <div class="form-group">
                                        <label for="name">DEPARTEMEN YANG MINTA</label>
                                        <input required value="{!! $data->departemen !!}" autocomplete="off" type="text" class="form-control" placeholder="isi departemen yang minta" name="departemen" readonly>
                                    </div>
                                </div>
                                <div class="col-md-12">
                                <h4>ITEM LIST BARANG</h4>
                                <hr>
                                    <div class="table-responsive">
                                        <table class="table table-striped">
                                            <thead>
                                                <tr>
                                                    <th>NAMA BARANG</th>
                                                    <th style="width:110px">QTY INBOUND</th>
                                                    <th style="width:100px">SATUAN</th>
                                                    <th style="width:100px">Action</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach($data->get_list as $edit_list)
                                                <tr >
                                                    <td><input type="hidden" name="id_list[]" value="{{ $edit_list->id }}"><I>{!! $edit_list->nama_item !!}</I>
                                                    </td>
                                                    <td><input type="number" class="form-control" name="qty[]" autocomplete="off" value="{!! $edit_list->qty_terima !!}" @if($edit_list->qty_teria > 0 || !$edit_list->acc) readonly @endif></td>
                                                    <td><i>{{$edit_list->sat_item}}</i></td>
                                                    <td>@if($edit_list->acc && $edit_list->qty_terima == 0)
                                                        <a class="btn btn-xs btn-danger" onclick="if(!confirm('item ini ditolak ?')) { return false }" href="{{ route('tolak_list', $edit_list->id)}}"><i class="fa fa-fw fa-close"></i></a>@elseif(!$edit_list->acc) <span class="btn btn-xs bg-purple"> ditolak </span>@else <span class="btn btn-xs bg-green"> inbound </span> @endif
                                                    </td>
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
                        <button type="submit" class="btn btn-primary" onclick="if(!confirm('simpan sebagai inbound ini ?')) { return false }">Simpan</button>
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
@stop