@extends('layouts.master')

@section('content')
<!-- PAGE CONTENT HERE-->
{{-- <ol class="breadcrumb">
    <li><a href="{{ url('/home') }}">Home</a></li>
</ol> --}}
@php 
$text = isset($_GET['q'])? $_GET['q'] : null; 
@endphp
<!-- #LAYOUT-->
<style>
    #ShowModalLv2 {
        z-index: 1050;
    }
    #ShowModalLv3 {
        z-index: 1060;
    }
    #EditModal {
        z-index: 1070;
    }
    .modal-backdrop {
        /* display: none;  */
    }
</style>
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
        <h1>Klasifikasi</h1>
    </section>

    <!-- Main content -->
    <section class="content">
        <!-- Default box -->
        <div class="box">
            <div class="box-header with-border">
            </div>
            <div class="box-body table-responsive">
                @if($datas->count() > 0)
                <table class="table table-bordered">
                    <tbody>
                        <tr>
                            <th style="width: 10px">#</th>
                            <th>Nama</th>
                            <th>Kode</th>
                            <th>Description</th>
                            <th>Action</th>
                        </tr>
                        @foreach ($datas as $data)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{$data->name}}</td>
                                <td>{{$data->code}}</td>
                                <td>{{$data->description}}</td>
                                <td>
                                    <a onclick="editModal('{{$data->id}}','{{$data->name}}','{{$data->code}}','{{$data->description}}')" href="javascript:;" class="btn btn-warning btn-xs">
                                        <i class="fa-xs ion-pencil"> edit</i>
                                    </a>
                                    <a onclick="showModalLv2('{{$data->id}}','{{$data->name}}')" href="javascript:;" class="btn btn-warning btn-xs">
                                        <i class="fa-xs ion-eye"> sub klasifikasi</i>
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <!-- /.box-body -->
           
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
</div>
@endsection
@include('klasifikasi.pop_up_edit')
@include('klasifikasi.pop_up_sub_klasifikasi')
@section('js')
<script>
    function editModal(id, name, code, keterangan) {
        $('#EditModal').modal('show'); 
        $('#EditModal [name="id_klasifikasi"]').val(id);
        $('#EditModal [name="nama"]').val(name);
        $('#EditModal [name="kode"]').val(code);
        $('#EditModal [name="keterangan"]').val(keterangan);
        $('#EditModal .show_name').html(name);
    }

    function showModalLv2(id, name) {
        $('#ShowModalLv2').modal('show');

        $.ajax({
            url: '<?= route("klasifikasi.level.dua") ?>?id_parent=' + id,
            type: 'GET',
            dataType: 'json',
            success: function (data) {
                const $tbody = $('.show_sub_klasifikasi');
                $('#ShowModalLv2 .show_name').html(name);
                $tbody.empty(); // Kosongkan tbody sebelum render ulang

                if (Array.isArray(data) && data.length > 0) {
                    $.each(data, function (index, value) {
                        let row = `
                            <tr>
                                <td>${value.name ?? '-'}</td>
                                <td>${value.code ?? '-'}</td>
                                <td>${value.description ?? '-'}</td>
                                <td>
                                    <button class="btn btn-sm btn-primary btn-xs" onclick="editModal('${value.id}','${value.name}','${value.code}','${value.description}')">Edit</button>
                                    <a onclick="showModalLv3('${value.id}','${value.name}')" href="javascript:;" class="btn btn-warning btn-xs">
                                        <i class="fa-xs ion-eye"> sub klasifikasi</i>
                                    </a>
                                </td>
                            </tr>
                        `;
                        $tbody.append(row);
                    });
                } else {
                    $tbody.append('<tr><td colspan="4" class="text-center">Tidak ada data</td></tr>');
                }
            },
            error: function (xhr, status, error) {
                console.error('Error:', error);
                alert('Terjadi kesalahan saat mengambil data.');
            }
        });
    }

    function showModalLv3(id, name) {
        
        $('#ShowModalLv2').modal('hide'); // Sembunyikan modal level 2 dulu
        $('#ShowModalLv3').modal('show'); // Tampilkan modal level 3

        $.ajax({
            url: '<?= route("klasifikasi.level.tiga") ?>?id_parent=' + id,
            type: 'GET',
            dataType: 'json',
            success: function (data) {
                $('#ShowModalLv3 .show_name').html(name);
                const $tbody = $('.show_sub_klasifikasi_lv3');
                $tbody.empty(); // Kosongkan tabel Level 3 sebelum isi
                
                if (Array.isArray(data) && data.length > 0) {
                    $.each(data, function (index, value) {
                        let row = `
                            <tr>
                                <td>${value.name ?? '-'}</td>
                                <td>${value.code ?? '-'}</td>
                                <td>${value.description ?? '-'}</td>
                                <td>
                                    <button class="btn btn-sm btn-primary" onclick="editModal('${value.id}','${value.name}','${value.code}','${value.description}')">Edit</button>
                                </td>
                            </tr>
                        `;
                        $tbody.append(row);
                    });
                } else {
                    $tbody.append('<tr><td colspan="4" class="text-center">Tidak ada data</td></tr>');
                }
            },
            error: function (xhr, status, error) {
                console.error('Error:', error);
                alert('Terjadi kesalahan saat mengambil data Level 3.');
            }
        });
    }


    $(document).ready(function () {
        $('#EditModal form').on('submit', function (e) {
            e.preventDefault(); // Cegah submit normal

            const form = $(this);
            const actionUrl = form.attr('action');
            const formData = form.serialize();

            $.ajax({
                url: actionUrl,
                method: 'POST',
                data: formData,
                success: function (response) {
                    $('#EditModal').modal('hide');

                    // Tampilkan notifikasi
                    alert('Data berhasil disimpan!');

                    // Refresh tabel subklasifikasi jika diperlukan
                    // showModalLv2(parent_id); ← kamu bisa passing parent_id ke fungsi ini

                },
                error: function (xhr) {
                    alert('Gagal menyimpan data');
                    console.error(xhr.responseText);
                }
            });
        });

        $('#ShowModalLv3').on('hidden.bs.modal', function () {
            $('#ShowModalLv2').modal('show');
        });
    });



</script>
@endsection