@extends('layouts.master')

@section('content')
{{Session::has('message')}}
<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
        <h1>
            Tabel Departemen Pengguna
        </h1>
    </section>

    <!-- Main content -->
    <section class="content">
        <!-- Default box -->
        <div class="box">
            <div class="box-header with-border">
                <h3 class="box-title">Data Departemen Pengguna</h3>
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
                <button class="btn btn-primary pull-right" onclick="addForm(`{{route('lokasi.store')}}`)">Buat Baru</button>
                @if($datas->count() > 0)
                <table class="table table-bordered">
                    <tbody>
                        <tr>
                            <th style="width: 10px">#</th>
                            <th>Nama Departemen Pengguna</th>
                            <th>Kode Departemen Pengguna</th>
                            <th style="width: 150px">Action</th>
                        </tr>
                        @foreach($datas as $i => $data)
                        <tr>
                            <td>{{ $datas->firstItem() + $i }}</td>
                            <td>{{ $data->nm_lokasi }}</td>
                            <td>{{ $data->kd_lokasi }}</td>
                            <td>
                                <button onclick="editForm(`{{route('lokasi.show', $data->id)}}`)" class="btn btn-sm btn-info btn-flat"><i class="fa fa-pencil"></i></button>
                                <button onclick="deleteData(`{{route('lokasi.show', $data->id)}}`)" class="btn btn-sm btn-danger btn-flat"><i class="fa fa-trash"></i></button>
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
    @includeIf('lokasi.form')
</div>
<!-- /.content-wrapper -->
@endsection
@section('js')
<script>
$(function() {
    $('#modal-form').on('submit', function (e) {
        if (! e.preventDefault()) {
            $.post($('#modal-form form').attr('action'), $('#modal-form form').serialize())
                .done((response) => {
                    console.log(response);
                    $('#modal-form').modal('hide');
                    table.ajax.reload();
                })
                .fail((errors) => {
                    alert('Tidak dapat menyimpan data');
                    return;
                });
        }
    });
});
function addForm(url) {
    $('#modal-form').modal('show');
    $('#modal-form .modal-title').text('Tambah Lokasi');

    $('#modal-form form')[0].reset();
    $('#modal-form form').attr('action', url);
    $('#modal-form [name=_method]').val('post');
    $('#modal-form [name=nama_kategori]').focus();
}

function editForm(url) {
    $('#modal-form').modal('show');
    $('#modal-form .modal-title').text('Edit Lokasi');
    $('#modal-form form')[0].reset();
    $('#modal-form form').attr('action', url);
    $('#modal-form [name=_method]').val('put');
    $('#modal-form [name=nama_kategori]').focus();

    $.get(url)
        .done((response) => {
            $('#modal-form [name=nm_lokasi]').val(response.nm_lokasi);
            $('#modal-form [name=kd_lokasi]').val(response.kd_lokasi);
        })
        .fail((errors) => {
            alert('Tidak dapat menampilkan data');
            return;
        });
}

function deleteData(url) {
    if (confirm('Yakin ingin menghapus data terpilih?')) {
        $.post(url, {
                '_token': $('[name=csrf-token]').attr('content'),
                '_method': 'delete'
            })
            .done((response) => {
                table.ajax.reload();
            })
            .fail((errors) => {
                alert('Tidak dapat menghapus data');
                return;
            });
    }
}
</script>
@stop