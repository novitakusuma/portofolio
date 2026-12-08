@extends('layouts.master')

@section('content')
{{Session::has('message')}}
<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
        <h1>
            HISTORY SKU 
        </h1>
    </section>

    <section class="content">
        @php 
            $key = isset($_GET['q'])?$_GET['q'] : null;
        @endphp
        <!-- Default box -->
        <div class="box">
            <div class="box-header with-border">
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
            <div class="box-body table-responsive">
                <table class="table table-bordered">
                    <tbody>
                        @if($datas->count()>0)
                        <tr>
                            <th style="width: 1%">#</th>
                            <th style="width: 10%">Tanggal Pengambilan</th>
                            <th style="width: 10%">Nomor SKU</th>
                            <th style="width: 10%">Kode Item</th>
                            <th style="width: 20%">Nama Barang</th>
                        </tr>
                        @foreach($datas as $i => $data)
                        <tr>
                            <td>{{ $i+1 }}</td>
                            <td>{{ $data->tanggal_pengambilan }}</td>
                            <td>{{ $data->kode_sku }}</td>
                            <td>{{ $data->kode_item }}</td>
                            <td>{{ $data->nama_lain }}</td>
                        </tr>
                        @endforeach
                        @else
                        <div class="card-body">
                            <h2>No Data</h2>
                        </div>
                        @endif
                    </tbody>
                </table>
            </div>
            <div class="box-footer clearfix">
                <div class="pull-right">
                {{ $datas->links() }}
                </div>
            </div>
            <!-- /.box-body -->
            
            <!-- /.box-footer-->
        </div>
        <!-- /.box -->
    </section>

    
</div>
<!-- /.content-wrapper -->
@endsection
@section('js')
<script>
$(function() {
    //Initialize Select2 Elements
    $('.select2').select2()
});
</script>
@stop