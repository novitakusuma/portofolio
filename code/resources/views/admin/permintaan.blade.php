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
        @php $key = isset($_GET['q'])?$_GET['q'] : null @endphp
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
            <!-- <div class="col-md-12">
                <form action="{{ url('c_permintaan') }}" method="get">
                    <div class="input-group input-group-sm">
                        <input type="text" class="form-control" name="q" value="{{$key}}" autocomplete="off">
                        <span class="input-group-btn">
                            <button type="submit" class="btn btn-info btn-flat">Go</button>
                        </span>
                    </div>
                </form>
            </div> -->
            <div class="box-body table-responsive">
                <table class="table table-bordered">
                    <tbody>
                        @if($datas->count()>0)
                        <tr>
                            <th style="width: 10px">#</th>
                            <th>NO PERMINTAAN</th>
                            <th>TGL PERMINTAAN</th>
                            <th>DIMINTA</th>
                            <th>DEPARTEMEN</th>
                            <th>DIBUAT</th>
                            <th>STATUS PERMINTAAN</th>
                            <th>Action</th>
                        </tr>
                        @foreach($datas as $i => $data)
                        <tr>
                            <td>{{ $datas->firstItem() + $i }}</td>
                            <td>{{ $data->no_permintaan }}</td>
                            <td>{{ \Carbon\Carbon::parse($data->tgl_permintaan)->format('d F Y')}}</td>
                            <td>{{ $data->diminta_oleh }}</td>
                            <td>{{ $data->departemen }}</td>
                            <td>{{ $data->dibuat_oleh }}</td>
                            <td>{{ call_stat_perm($data->status) }}</td>
                            <td><a class="btn btn-xs btn-success" target="_blank" href="{!! route('permintaan.show', $data->id) !!}" title="show data"><i class="fa fa-fw fa-eye"></i> lihat</a>
                            </td>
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
</div>
<!-- /.content-wrapper -->
@endsection
@section('js')
<script>
</script>
@stop