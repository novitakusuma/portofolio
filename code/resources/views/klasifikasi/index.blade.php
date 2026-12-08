@extends('layouts.master')
@section('content')
@php 
    $cari = isset($_GET['cari']) ? $_GET['cari'] : null; 
    $text = isset($_GET['q'])? $_GET['q'] : null; 
@endphp
<div class="main-panel">
    <div class="content">
        <div class="page-inner">
			<div class="page-header">
				<h4 class="page-title">Klasifikasi</h4>
				<ul class="breadcrumbs">
					<li class="nav-home">
						<a href="#">
							<i class="flaticon-home"></i>
						</a>
					</li>
					<li class="separator">
						<i class="flaticon-right-arrow"></i>
					</li>
					<li class="nav-item">
						<a href="#">Kamus</a>
					</li>
					<li class="separator">
						<i class="flaticon-right-arrow"></i>
					</li>
					<li class="nav-item">
						<a href="{!! route('klasifikasi.index') !!}">Tabel Klasifikasi Item</a>
					</li>
				</ul>
			</div>
            <div class="row">
                <div class="col-md-12">
                    <div class="card">
                        <div class="card-header">
                            <h4 class="card-title">Tabel Klasifikasi Item</h4>
                            <div align="right">
                                <button class="btn btn-primary btn-round ml-auto btn-sm" onclick="addDataKlaSatu()" href="javascript:;"> Tambah Klasifikasi 1 </button> &nbsp;&nbsp;
                                <button class="btn btn-primary btn-round ml-auto btn-sm" onclick="addDataKlaDua()" href="javascript:;"> Tambah Klasifikasi 2 </button> &nbsp;&nbsp;
                                <button class="btn btn-primary btn-round ml-auto btn-sm" onclick="addDataKlaTiga()" href="javascript:;"> Tambah Klasifikasi 3 </button> &nbsp;&nbsp;
                                <a class="btn btn-primary btn-round ml-auto btn-sm" href="{{route('klasifikasi.level.satu')}}"> Lihat Klasifikasi </a>
                            </div>
                        </div>
                        <div class="card-body">
                            <form action="{{ url('/cari_klasifikasi') }}" method="get">
                                <div class="input-group">
                                    <div class="input-group-btn">
                                        <select name="cari" class="btn btn-info btn-sm">
                                            <option value="kode_item" class="btn btn-default" @if ($cari=='kode_item')selected @endif> Kode Item </option>
                                            <option value="name" class="btn btn-default" @if ($cari=='name')selected @endif> Nama Klasifikasi/Nama Item </option>
                                            <option value="code1" class="btn btn-default" @if ($cari=='code1')selected @endif> Kode Klasifikasi 1 </option>
                                            <option value="code2" class="btn btn-default" @if ($cari=='code2')selected @endif> Kode Klasifikasi 2 </option>
                                            <option value="code3" class="btn btn-default" @if ($cari=='code3')selected @endif> Kode Klasifikasi 3 </option>
                                        </select>
                                    </div>
                                    <input type="text" class="form-control form-control-sm" name="q" value="{{$text}}" autocomplete="off">
                                    <span class="input-group-btn">
                                        <button type="submit" class="btn btn-info btn-flat btn-sm">Go</button>
                                    </span>
                                </div>
                            </form>
                            <br>
                            @if($datas->count()>0)
                                <div class="table-responsive">
                                    <table class="table table-striped table-hover" id="tb_departemen">
                                        <thead>
                                            <tr>
                                                <th width="5%">No. </th>
                                                <th width="15%">Klasifikasi 1 </th>
                                                <th width="10%">Kode Klasifikasi 1</th>
                                                <th width="15%">Klasifikasi 2</th>
                                                <th width="10%">Kode Klasifikasi 2</th>
                                                <th width="25%">Nama Item</th>
                                                <th width="10%">Kode Item</th>
                                                <th>Nomor Item</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($datas as $i => $data)
                                                <tr>
                                                    <td>{{ $datas->firstItem() + $i }}</td>
                                                    <td>{!! $data['klasifikasi_level1'] !!}</td>
                                                    <td>{!! $data['kode_level1'] !!}</td>
                                                    <td>{!! $data['klasifikasi_level2'] !!}</td>
                                                    <td>{!! $data['kode_level2'] !!}</td>
                                                    <td>{!! $data['nama_item'] !!}</td>
                                                    <td>{!! $data['kode_level3'] !!}</td>
                                                    <td>{!! $data['kode_item_sku'] !!}</td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                                <div class="table-bar">
                                    <nav class="pull-xs-right">
                                        <small>Showing {{$datas->count()}} data; {{$datas->currentpage()}} of {{$datas->lastPage()}} page</small>
                                        <ul class="pagination justify-content-end">
                                            @php if (1 < $datas->currentpage()){ @endphp
                                            <li class="page-item"><a class="page-link" href="{{ $datas->previousPageUrl() }}">«</a></li>
                                            @php } @endphp
                                            <li class="page-item active"><a class="page-link" href="#">{{ $datas->currentpage() }}</a></li>
                                            @php if ($datas->currentpage() < $datas->lastPage()){ @endphp
                                            <li class="page-item"><a class="page-link" href="{{ $datas->nextPageUrl() }}">»</a></li>
                                            @php } @endphp
                                        </ul>
                                    </nav>
                                </div>
                            @else
                                <h2>Data Tidak Tersedia</h2>
                            @endif
                        </div>
                    </div>
				</div>
            </div>
        </div>
    </div>
</div>
@include('klasifikasi.pop_up_klasifikasi_satu')
@include('klasifikasi.pop_up_klasifikasi_dua')
@include('klasifikasi.pop_up_klasifikasi_tiga')
@endsection
@section('js')
<script>
    

    function addDataKlaSatu() {
        $('#addModalKlaSatu').modal('show');
    }
    function addDataKlaDua() {
        $('#addModalKlaDua').modal('show');
    }
    function addDataKlaTiga() {
        $('#addModalKlaTiga').modal('show');
    }
    
    $('.select2').select2({
        width: '100%' 
    });

    function editModal(id, name, code, keterangan) {
        $('#EditModal').modal('show');
        $('#EditModal [name="id_klasifikasi"]').val(id);
        $('#EditModal [name="nama"]').val(name);
        $('#EditModal [name="kode"]').val(code);
        $('#EditModal [name="keterangan"]').val(keterangan);
    }

    $('.modal').on('shown.bs.modal', function () {
        $(this).find('.select2').select2({
            width: '100%',
            dropdownParent: $(this)
        });
    });

    $(document).on('change', '.klasifikasi_satu', function() {
        let klasifikasiSatu = $(this).val();
        let klasifikasiDua = $(".klasifikasi_dua");
        
        if (!klasifikasiSatu) {
            klasifikasiDua.empty();
            klasifikasiDua.append('<option value="">Pilih Klasifikasi Dua</option>');
            return;
        }
        
        klasifikasiDua.empty();
        klasifikasiDua.append('<option value="">Loading...</option>');
        
        $.ajax({
            url: '<?= route("klasifikasi.get.sub") ?>?id=' + klasifikasiSatu,
            type: 'GET',
            dataType: 'json', // Pastikan response dalam format JSON
            success: function(data) {
                console.log(data);
                klasifikasiDua.empty();
                klasifikasiDua.html('<option value="">Pilih Klasifikasi Dua</option>');
                if (data && data.data && data.data.length > 0) {
                    $.each(data.data, function(key, value) {
                        klasifikasiDua.append(
                            '<option value="' + value.id + '">' + value.code + " - " + value.name + '</option>'
                        );
                    });
                } else {
                    klasifikasiDua.html('<option value="">Pilih Klasifikasi Dua</option><option value="">Tidak ada data tersedia</option>');
                }
            },
            error: function(xhr, status, error) {
                console.error('Error:', error);
                klasifikasiDua.empty();
                klasifikasiDua.append('<option value="">Error memuat data</option>');
            }
        });
    });
    
    $(document).ready(function() {
        let klasifikasiDua = $(".klasifikasi_dua");
        klasifikasiDua.empty();
        klasifikasiDua.append('<option value="">Pilih Klasifikasi Dua</option>');
    });
</script>
@stop