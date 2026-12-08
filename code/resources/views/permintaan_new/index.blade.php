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
				<h4 class="page-title">Permintaan Barang</h4>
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
						<a href="#">Permintaan Barang</a>
					</li>
					<li class="separator">
						<i class="flaticon-right-arrow"></i>
					</li>
					<li class="nav-item">
						<a href="{!! route('permintaan.index') !!}">Tabel Permintaan Barang</a>
					</li>
				</ul>
			</div>
            <div class="row">
				<div class="col-md-12">
                    <div class="card">
                        <div class="card-header">
                            <div class="d-flex align-items-center">
                                <h4 class="card-title">Tabel Permintaan Barang</h4>
                            </div>
                            <div class="d-flex align-items-center">
                                <a href="{!! route('permintaan_new.create') !!}" class="btn btn-primary btn-round ml-auto btn-sm">Buat Permintaan Barang</a>
                            </div>
                        </div>
                        <div class="card-body">
                            <form action="{{ url('/cari_permintaan_new') }}" method="get">
                                <div class="input-group">
                                    <div class="input-group-btn">
                                        <select name="cari" class="btn btn-info btn-sm">
                                            <option value="no_permintaan" class="btn btn-default" @if (request()->get('cari') == 'no_permintaan')selected @endif > Nomor Permintaan </option>
                                            <option value="diminta_oleh" class="btn btn-default" @if (request()->get('cari') == 'diminta_oleh')selected @endif > Nama Pemesan </option>
                                            <option value="departemen" class="btn btn-default" @if (request()->get('cari') == 'departemen')selected @endif > Departemen </option>
                                            <option value="nama_barang" class="btn btn-default" @if (request()->get('cari') == 'nama_barang')selected @endif > Nama Barang </option>
                                            <option value="dibuat_oleh" class="btn btn-default" @if (request()->get('cari') == 'dibuat_oleh')selected @endif > Dibuat Oleh </option>
                                            <option value="progres_po" class="btn btn-default" @if (request()->get('cari') == 'progres_po')selected @endif > Status </option>
                                            <option value="jenis_kat" class="btn btn-default" @if (request()->get('cari') == 'jenis_kat')selected @endif > Jenis Kategori </option>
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
                                                <th style="width: 10%">Nomor Permintaan</th>
                                                <th style="width: 10%">Lokasi</th>
                                                <th style="width: 10%">Tanggal Permintaan</th>
                                                <th>Dibuat</th>
                                                <th>Status</th>
                                                <th>Sisa Batas Waktu</th>
                                                <th style="width: 30%">List Barang</th>
                                                <th>Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($datas as $i => $data)
                                                <tr>
                                                    <td>{{ $datas->firstItem() + $i }}</td>
                                                    <td>{{ $data->no_permintaan }}</td>
                                                    <td>@if($data->lok_area == 'P' || $data->lok_area == 'PN'){{ 'AREA PABRIK' }}@elseif($data->lok_area == 'G'){{ 'AREA GUDANG' }}@else {{ '-' }} @endif</td>
                                                    <td>{{ \Carbon\Carbon::parse($data->tgl_permintaan)->format('d F Y')}}</td>
                                                    <td width="7%">{{ $data->dibuat_oleh }}@if($data->jenis_kat == 1) <i>(import&local)</i> & Lokal @elseif($data->jenis_kat == 2)<i> (import) </i> @else <i>(lokal)</i> @endif</td><td width="7%">{{$data->progres_po}} @if($data->progres_po != "belum diproses") <i>({{ \Carbon\Carbon::parse($data->updated_at)->format('d/m/y')}}) @endif</i></td>
                                                    <td>
                                                        @php
                                                            $tglAwal = \Carbon\Carbon::parse($data->created_at);
                                                            $tglAkhir = $tglAwal->copy()->addDays($data->batas_waktu);
                                                            $selisih = $tglAkhir->diffInDays(\Carbon\Carbon::now());
                                                        @endphp
                                                        {{ $selisih }} Hari lagi                                                        
                                                    <td width="15%">{!! call_brg_perm_new($data->id) !!}</td>
                                                    <td style="white-space: nowrap;">
                                                        <div style="display: flex; align-items: center; gap: 5px;">
                                                            @if($data->status != 2)
                                                            <form width="100px" action="{{ route('permintaan_new.destroy', $data->id) }}" method="post"> 
                                                                {{ csrf_field() }}
                                                                {{ method_field('delete') }}
                                                                <a class="btn btn-success m-r-2 btn-xs" target="_blank" href="{!! route('permintaan_new.show', $data->id) !!}" title="show data">Lihat</a>
                                                                @if($data->progres_po == "belum diproses")
                                                                <a class="btn btn-warning m-r-2 btn-xs" title="view" type="button" href="{!! route('permintaan_new.edit',$data->id) !!}">Edit</a>
                                                                <button class="btn btn-danger btn-xs" type="submit" onclick="if (!confirm('Hapus data permintaan ini?')) { return false }">Hapus</button>
                                                                @endif
                                                            </form>
                                                            @else
                                                            <a class="btn btn-success m-r-2 btn-xs" target="_blank" href="{!! route('permintaan_new.show', $data->id) !!}" title="show data">Lihat</a>
                                                            @endif
                                                        </div>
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