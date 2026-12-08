@extends('layouts.master')
@section('content')
<div class="main-panel">
    <div class="content">
        <div class="page-inner">
			<div class="page-header">
				<h4 class="page-title">Stok Asset Tersedia</h4>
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
						<a href="#">Stok Asset</a>
					</li>
					<li class="separator">
						<i class="flaticon-right-arrow"></i>
					</li>
					<li class="nav-item">
						<a href="{!! route('stok_asset') !!}">Tabel Stok Asset</a>
					</li>
                    <li class="separator">
						<i class="flaticon-right-arrow"></i>
					</li>
					<li class="nav-item">
						<a href="#">Tabel Stok Asset Tersedia</a>
					</li>
				</ul>
			</div>
            <div class="row">
				<div class="col-md-12">
                    <div class="card">
                        <div class="card-header">
                            <div class="d-flex align-items-center">
                                <h4 class="card-title">Tabel Stok Asset Tersedia </h4>
                                <h6 class="card-title"></h6>
                            </div>
                        </div>
                        <div class="card-body">
                            @if($datas->count()>0)
                            <div class="table-responsive">
                                <table class="table table-striped table-hover" id="tb_line">
                                    <thead>
                                        <tr>
                                            <th style="width: 1%">#</th>
                                            <th style="width: 20%">Nama Asset</th>
                                            <th style="width: 19%">Nomor Asset</th>
                                            <th style="width: 10%">SN</th>
                                            <th style="width: 12%">Kondisi Barang</th>
                                            <th style="width: 15%">Detail Barang</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($datas as $i => $data)
                                            <tr>
                                                <td>{{ $i+1 }}</td>
                                                <td>{{ $data->get_stok->get_nama_barang->name }}</td>
                                                <td>{{ $data->nomor_asset }}</td>
                                                <td>{{ $data->sn }}</td>
                                                <td>@if($data->kondisi_barang == 0)
                                                        Buruk/Rusak
                                                    @else
                                                        Baik
                                                    @endif
                                                </td>
                                                <td>{{ $data->detail_barang }}</td>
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
@endsection
@section('js')
@stop