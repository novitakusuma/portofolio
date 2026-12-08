@extends('layouts.master')
@section('content')
@php 
$cari = isset($_GET['cari']) ? $_GET['cari'] : null; 
$text = isset($_GET['q'])? $_GET['q'] : null; 
$key = isset($_GET['q'])?$_GET['q'] : null;
@endphp
<div class="main-panel">
    <div class="content">
        <div class="page-inner">
			<div class="page-header">
				<h4 class="page-title">Pengambilan Barang</h4>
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
						<a href="#">Pengambilan Barang</a>
					</li>
					<li class="separator">
						<i class="flaticon-right-arrow"></i>
					</li>
					<li class="nav-item">
						<a href="{!! route('pengambilan.index') !!}">Tabel Pengambilan Barang</a>
					</li>
				</ul>
			</div>
            <div class="row">
				<div class="col-md-12">
                    <div class="card">
                        <div class="card-header">
                            <div class="d-flex align-items-center">
                                <h4 class="card-title">Tabel Pengambilan Barang</h4>
                                <a href="{!! route('pengambilan_new.create') !!}" class="btn btn-primary btn-round ml-auto btn-sm">Buat Pengambilan Barang</a>
                            </div>
                        </div>
                        <div class="card-body">
                            <form action="{{ url('/cari_pengambilan') }}" method="get">
                                <div class="input-group">
                                    <div class="input-group-btn">
                                        <select name="cari" class="btn btn-info btn-sm">
                                            <option value="no_pengambilan" class="btn btn-default" @if (request()->get('cari') == 'no_pengambilan')selected @endif > Nomor Pengambilan </option>
                                            <option value="diminta_oleh" class="btn btn-default" @if (request()->get('cari') == 'diminta_oleh')selected @endif > Nama Pemesan </option>
                                            <option value="departemen" class="btn btn-default" @if (request()->get('cari') == 'departemen')selected @endif > Departemen </option>
                                            <option value="nama_barang" class="btn btn-default" @if (request()->get('cari') == 'nama_barang')selected @endif > Nama Barang </option>
                                            <option value="dibuat_oleh" class="btn btn-default" @if (request()->get('cari') == 'dibuat_oleh')selected @endif > Dibuat Oleh </option>
                                        </select>
                                    </div>
                                    <input type="text" class="form-control form-control-sm" name="q" value="{{$key}}" autocomplete="off">
                                    <span class="input-group-btn">
                                        <button type="submit" class="btn btn-info btn-flat btn-sm">Go</button>
                                    </span>
                                </div>
                            </form>
                            <br>
                            @if($datas->count()>0)
                                <div class="table-responsive">
                                    <table class="table table-striped table-hover" id="tb_line">
                                        <thead>
                                            <tr>
                                                <th style="width: 1%">No. </th>
                                                <th style="width: 10%">Nomor Pengambilan</th>
                                                <th style="width: 10%">Lokasi</th>
                                                <th>Tanggal Pengambilan</th>
                                                <th>Diminta</th>
                                                <th>Kode Line</th>
                                                <th>Dibuat</th>
                                                <th>List Barang</th>
                                                <th>Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($datas as $i => $data)
                                                <tr>
                                                    <td>{{ $datas->firstItem() + $i }}</td>
                                                    <td>{{ $data->no_pengambilan }}</td>
                                                    <td>@if($data->lok_area == 'P' || $data->lok_area == 'PN'){{ 'AREA PABRIK' }}@elseif($data->lok_area == 'G'){{ 'AREA GUDANG' }}@else {{ '-' }} @endif</td>
                                                    <td>{{ \Carbon\Carbon::parse($data->tgl_pengambilan)->format('d F Y')}}</td>
                                                    <td width="7%">{{ $data->get_ppic->nama }}</td>
                                                    <td>{{ $data->get_kode_line->code }}</td>
                                                    <td width="7%">{{ $data->dibuat_oleh }}</td>
                                                    <td width="15%">{!! call_brg_peng_new($data->id) !!}</td>
                                                    <td>
                                                        <!-- status = 0 baru dibuat -->
                                                        <!-- status = 1 sudah cetak -->
                                                        @if($data->status != 1)
                                                            <form action="{{ route('pengambilan_new.destroy', $data->id) }}" method="post">
                                                                {{ csrf_field() }}
                                                                {{ method_field('delete') }}
                                                                <a class="btn btn-success m-r-2 btn-xs" target="_blank" href="{!! route('pengambilan_new.show', $data->id) !!}" title="show data">Lihat</a>
                                                                <a class="btn btn-warning m-r-2 btn-xs" href="{!! route('pengambilan_new.edit',$data->id) !!}" title="edit data">Edit</a>
                                                                <button class="btn btn-danger btn-xs" type="submit" onclick="if(!confirm('Hapus pengambilan ini ?')) { return false }">Hapus</button>
                                                                <!-- <a href="{{ route('cetak_pengambilan',$data['id']) }}" class="btn btn-primary btn-xs" target="_blank" type="button" onclick="if(!confirm('Pengambilan akan di kunci dan tidak dapat di edit \nCek kembali detail pengambilan sebelum di cetak.. \nTetap Cetak Pengambilan ?')) { return false } else{ }">Cetak</a> -->
                                                            </form>
                                                        @else
                                                            <a class="btn btn-success m-r-2 btn-xs" target="_blank" href="{!! route('pengambilan_new.show', $data->id) !!}" title="show data">Lihat</a>
                                                        @endif
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                                <div class="table-bar">
                                    <nav class="pull-xs-right">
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
@endsection
@section('js')
<script >
    $('.select2').select2({ 
        width: '100%' 
    });
</script>
@stop