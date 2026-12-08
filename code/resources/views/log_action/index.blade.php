@extends('layouts.master')

@section('content')
{{Session::has('message')}}
<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
        <h1>
            Tabel Pengguna Maintenace
        </h1>
    </section>

    <!-- Main content -->
    <section class="content">
        <!-- Default box -->
        <div class="box">
            <div class="box-header with-border">
                <h3 class="box-title">Data Aktifitas User</h3>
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
            </div>
            <div class="box-body table-responsive">
                @if($datas->count()>0)
                <table class="table table-bordered">
                    <tbody>
                        <tr>
                            <th style="width: 120px">#</th>
                            <th>Username</th>
                            <th>Aktifitas</th>
                        </tr>
                        @foreach($datas as $i => $data)
                        <tr>
                            <td>{{ Carbon\Carbon::parse($data->created_at)->formatLocalized('%d %B %Y')}}</td>
                            <td>{{ $data->created_by }}</td>
                            <td>{{ $data->action }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <!-- /.box-body -->
            <div class="box-footer clearfix">
                <ul class="pagination pagination-sm no-margin pull-right">
                    @php if (1 < $datas->currentpage()){ @endphp
                        <li><a href="{{ $datas->previousPageUrl() }}">« prev</a></li>
                        @php } @endphp
                        <li><a href="#">{{ $datas->currentpage() }}</a></li>
                        @php if ($datas->currentpage() < $datas->lastPage()){ @endphp
                            <li><a href="{{ $datas->nextPageUrl() }}">next »</a></li>
                            @php } @endphp
                </ul>
            </div>
            <!-- /.box-footer-->
            @else
            <div class="card-body">
                <h2>Data tidak ditemukan...</h2>
            </div>
            @endif
        </div>
        <!-- /.box -->
    </section>
</div>
<!-- /.content-wrapper -->
@endsection
@section('js')
@stop