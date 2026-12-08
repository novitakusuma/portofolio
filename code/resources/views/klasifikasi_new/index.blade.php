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
						<a href="{!! route('klasifikasi_items.index') !!}">Tabel Klasifikasi Item</a>
					</li>
				</ul>
			</div>
            <div class="row">
				<div class="col-md-12">
                    <div class="card">
                        <div class="card-header">
                            <div class="d-flex align-items-center">
                                <h4 class="card-title">Tabel Klasifikasi Item </h4> &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp;&nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp;&nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp;&nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp;&nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp;&nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp;&nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp;&nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp;
                                <button class="btn btn-primary btn-round ml-auto btn-sm" onclick="addDataKlaSatu()" href="javascript:;"> Tambah Klasifikasi 1 </button> &nbsp;&nbsp;
                                <button class="btn btn-primary btn-round ml-auto btn-sm" onclick="addDataKlaDua()" href="javascript:;"> Tambah Klasifikasi 2 </button> &nbsp;&nbsp;
                                <button class="btn btn-primary btn-round ml-auto btn-sm" onclick="addDataKlaTiga()" href="javascript:;"> Tambah Klasifikasi 3 </button> &nbsp;&nbsp;
                                <button class="btn btn-primary btn-round btn-sm" data-toggle="modal" data-target="#addRowModal"> Lihat Sub Klasifikasi </button>
                            </div>
                        </div>
                        <div class="card-body">
                            <form action="{{ url('/cari_klasifikasi') }}" method="get">
                                <div class="input-group">
                                    <div class="input-group-btn">
                                        <select name="cari" class="btn btn-info btn-sm">
                                            <option value="name" class="btn btn-default" @if ($cari=='name')selected @endif> Nama Klasifikasi / Nama Item </option>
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
@include('klasifikasi_new.pop_up_klasifikasi_satu')
@include('klasifikasi_new.pop_up_klasifikasi_dua')
@include('klasifikasi_new.pop_up_klasifikasi_tiga')
@endsection
@section('js')
@stop