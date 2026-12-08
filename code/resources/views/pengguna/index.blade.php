@extends('layouts.master')

@section('content')
{{Session::has('message')}}
<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
        <h1>
            Tabel Pengguna
        </h1>
    </section>

    <!-- Main content -->
    <section class="content">
        <!-- Default box -->
        <div class="box">
            <div class="box-header with-border">
                <h3 class="box-title">Data pengguna</h3>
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
            <div class="col-md-12">
                <button class="btn btn-primary pull-right" data-toggle="modal" data-target="#add_pengguna" >Buat Pengguna</button>
                <br>
            </div>
            <div class="box-body table-responsive">
                @if($datas->count()>0)
                <table class="table table-bordered">
                    <tbody>
                        <tr>
                            <th style="width: 10px">#</th>
                            <th>Nama</th>
                            <th>Username</th>
                            <th>Email</th>
                            <th>Lokasi</th>
                            <th>Status</th>
                            <th style="width: 150px">Action</th>
                        </tr>
                        @foreach($datas as $i => $data)
                        <tr>
                            <td>{{ $datas->firstItem() + $i }}</td>
                            <td>{{ $data->name }}</td>
                            <td>{{ $data->username }}</td>
                            <td>{{ $data->email }}</td>
                            <td>{{ nm_akses($data->akses) }}</td>
                            <td>@if($data->active) AKTIF @else NOT ACTIVE @endif</td>
                            <td>
                                <form width="225px" action="{!! route('pengguna.destroy', $data->id) !!}" method="post">
                                {{ csrf_field() }}
                                {{ method_field('delete') }}
                                <a class="btn btn-xs btn-success" href="{!! route('reset_pass', $data->id) !!}" onclick="if(!confirm('password user akan di reset ?')) { return false }">reset</a>
                                <a class="btn btn-xs btn-warning" data-toggle="modal" data-target="#edit_pengguna_{{$data->id}}" >edit</a>
                                <button class="btn btn-xs btn-danger" type="submit" onclick="if(!confirm('pengguna ini akan dihapus ?')) { return false }">hapus</button>
                                </form>
                            </td>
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
     <!-- /.content -->
     <div class="modal fade" id="add_pengguna">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span></button>
                    <h4 class="modal-title">Buat Pengguna Baru</h4>
                </div>
                <form role="form" action="{{ route('pengguna.store') }}" method="post">
                    <div class="modal-body">
                        <!-- form start -->
                        {{ csrf_field() }}
                        <div class="box-body">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="username">Username</label>
                                        <span class="text-red" style="font-size:8pt"> *harus di isi</span>
                                        <input required autocomplete="off" type="text" class="form-control" placeholder="isi username" name="username">
                                    </div>
                                    <div class="form-group">
                                        <label for="email">Email</label>
                                        <span class="text-red" style="font-size:8pt"> *harus di isi</span>
                                        <input required autocomplete="off" type="text" class="form-control" placeholder="isi email" name="email">
                                    </div>
                                    <div class="form-group">
                                        <label for="password">Password</label>
                                        <span class="text-red" style="font-size:8pt"> *harus di isi</span>
                                        <input required autocomplete="off" type="password" class="form-control" placeholder="isi password" name="password">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="name">Nama Pengguna</label>
                                        <span class="text-red" style="font-size:8pt"> *harus di isi</span>
                                        <input required autocomplete="off" type="text" class="form-control" placeholder="isi nama" name="name">
                                    </div>
                                    <div class="form-group">
                                        <label for="level">Level Pengguna</label>
                                        <span class="text-red" style="font-size:8pt"> *harus di isi</span>
                                        <select name="akses" class="form-control select2" style="width: 100%;" required autocomplete="off">
                                            <option selected disabled>-- Pilih --</option>
                                            <option value="root">ROOT</option>
                                            @foreach($lokasis as $lokasi)
                                            <option value="{!! $lokasi->kd_lokasi !!}">{!! $lokasi->nm_lokasi !!}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- /.box-body -->
                    </div>
                    <div class="modal-footer">
                        <button type="submit" class="btn btn-primary" onclick="if (!confirm('buat pengguna baru ?')) { return false }">Simpan</button>
                    </div>
                </form>
            </div>
            <!-- /.modal-content -->
        </div>
        <!-- /.modal-dialog -->
    </div>
    <!-- /.modal -->
    <!-- /.content -->
    
    @if($datas->count()>0)
    @foreach($datas as $i => $dt_edit)
    <div class="modal fade" id="edit_pengguna_{{$dt_edit->id}}">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span></button>
                    <h4 class="modal-title">Edit Pengguna</h4>
                </div>
                <form role="form" action="{{ route('pengguna.update', $dt_edit->id) }}" method="post">
                    <div class="modal-body">
                        <!-- form start -->
                        {{ csrf_field() }}
                        {{ method_field('put') }}
                        <div class="box-body">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="username">Username</label>
                                        <span class="text-red" style="font-size:8pt"> *harus di isi</span>
                                        <input required autocomplete="off" type="text" class="form-control" placeholder="isi username" name="username" value="{{$dt_edit->username}}">
                                    </div>
                                    <div class="form-group">
                                        <label for="email">Email</label>
                                        <span class="text-red" style="font-size:8pt"> *harus di isi</span>
                                        <input required autocomplete="off" type="text" class="form-control" placeholder="isi email" name="email" value="{{$dt_edit->email}}">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="name">Nama Pengguna</label>
                                        <span class="text-red" style="font-size:8pt"> *harus di isi</span>
                                        <input required autocomplete="off" type="text" class="form-control" placeholder="isi nama" name="name" value="{{$dt_edit->name}}">
                                    </div>
                                    <div class="form-group">
                                        <label for="level">Level Pengguna</label>
                                        <span class="text-red" style="font-size:8pt"> *harus di isi</span>
                                        <select name="akses" class="form-control select2" style="width: 100%;" required autocomplete="off">
                                            <option selected disabled>-- Pilih --</option>
                                            @foreach($lokasis as $lok)
                                            <option @if($dt_edit->akses ==$lok->kd_lokasi) selected @endif value="{!! $lok->kd_lokasi !!}">{!! $lok->nm_lokasi !!}</option>
                                            @endforeach
                                            <option @if($dt_edit->akses =='root') selected @endif value="root">ROOT</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- /.box-body -->
                    </div>
                    <div class="modal-footer">
                        <button type="submit" class="btn btn-primary" onclick="if (!confirm('edit pengguna ini ?')) { return false }">Simpan</button>
                    </div>
                </form>
            </div>
            <!-- /.modal-content -->
        </div>
        <!-- /.modal-dialog -->
    </div>
    <!-- /.modal -->
    @endforeach
    @endif
</div>
<!-- /.content-wrapper -->
@endsection
@section('js')
<script>
$(function() {
    //Initialize Select2 Elements
    $('.select2').select2()
})
$('.datepicker').datepicker({
        autoclose: true
});


</script>
@stop