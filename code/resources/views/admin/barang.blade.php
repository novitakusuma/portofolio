@extends('layouts.master')

@section('content')
{{Session::has('message')}}
<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
        <h1>
            Data Stok Barang
        </h1>
    </section>

    <!-- Main content -->
    <section class="content">
        @php $key = isset($_GET['q'])?$_GET['q'] : null @endphp
        <!-- Default box -->
        <div class="box">
            <div class="box-header with-border">
                <h3 class="box-title">Tabel Data Stok Barang</h3>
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
            <div class="col-md-12">
                <form action="{{ url('/c_stok') }}" method="get">
                    <div class="input-group input-group-sm">
                        <div class="input-group-btn">
                            <select name="cari" class="btn btn-warning">
                                <option value="nama" class="btn btn-default" @if (request()->get('cari') ==
                                    'nama')selected @endif > Nama Barang</option>
                                <option value="code" class="btn btn-default" @if (request()->get('cari') ==
                                    'code')selected @endif > Kode Barang</option>
                            </select>
                        </div>
                        <input type="text" class="form-control" name="q" value="{{$key}}" autocomplete="off">
                        <span class="input-group-btn">
                            <button type="submit" class="btn btn-info btn-flat">Go</button>
                        </span>
                    </div>
                </form>
            </div>
            <div class="box-body table-responsive">
                <table class="table table-bordered">
                    <tbody>
                        @if($datas->count()>0)
                        <tr>
                            <th style="width: 10px">#</th>
                            <th>Nama Barang</th>
                            <th>Kode Barang</th>
                            <th>Quantity</th>
                            <th>Jenis</th>
                        </tr>
                        @foreach($datas as $i => $data)
                        <tr>
                            <td>{{ $datas->firstItem() + $i }}</td>
                            <td>{{ $data->nama_barang }}</td>
                            <td>@if($data->code_stok) {{ $data->kd_barang }} @else none @endif</td>
                            <td>{{ $data->qty_barang.' / '.$data->get_sat->nama_satuan }}</td>
                            <td>{{ $data->jenis_barang }}</td>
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
            <!-- /.box-body -->
            <!-- /.box-body -->
            <div class="box-footer clearfix">
                <ul class="pagination pagination-sm no-margin pull-right">
                    <?php if (1 < $datas->currentpage()){ ?>
                    <li><a href="{{ $datas->previousPageUrl() }}">«</a></li>
                    <?php } ?>
                    <li><a href="#">{{ $datas->currentpage() }}</a></li>
                    <?php if ($datas->currentpage() < $datas->lastPage()){ ?>
                    <li><a href="{{ $datas->nextPageUrl() }}">»</a></li>
                    <?php } ?>
                </ul>
            </div>
            <!-- /.box-footer-->
        </div>
        <!-- /.box -->

    </section>
    <!-- /.content -->
</div>
<!-- /.content-wrapper -->
@endsection
@section('js')
@stop