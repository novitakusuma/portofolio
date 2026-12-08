@extends('layouts.master')
@section('content')
<div class="main-panel">
    <div class="content">
        <div class="page-inner">
			<div class="page-header">
				<h4 class="page-title">History Barang</h4>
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
						<a href="#">Stok Barang</a>
					</li>
					<li class="separator">
						<i class="flaticon-right-arrow"></i>
					</li>
					<li class="nav-item">
						<a href="{!! route('stok.index') !!}">Tabel Stok Barang</a>
					</li>
                    <li class="separator">
						<i class="flaticon-right-arrow"></i>
					</li>
					<li class="nav-item">
						<a href="#">Tabel History Barang</a>
					</li>
				</ul>
			</div>
            <div class="row">
				<div class="col-md-12">
                    <div class="card">
                        <div class="card-header">
                            <div class="d-flex align-items-center">
                                <h4 class="card-title">Tabel History Barang </h4>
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
                                            <th style="width: 10%">Tanggal</th>
                                            <th style="width: 10%">Detail</th>
                                            <th style="width: 20%">Nomor Referensi</th>
                                            <th style="width: 10%">Diminta Oleh</th>
                                            <th style="width: 10%">Quantity</th>
                                            <th style="width: 10%">Total</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($datas as $i => $data)
                                            <tr>
                                                <td>{{ $loop->iteration }}</td>
                                                <td>{{ $data->created_at }}</td>
                                                @if($data->pengambilan)
                                                <td><span class="badge badge-info">PENGAMBILAN</span></td>
                                                <td>{{ $data->no_ref }}</td>
                                                <td>#</td>
                                                <td>PENGAMBILAN</td>
                                                <td>PENGAMBILAN</td>
                                                @elseif($data->permintaan)
                                                <td><span class="badge badge-warning">PERMINTAAN</span></td>
                                                <td>{{ $data->no_ref }}</td>
                                                <td>@if($data->pengambilan && $data->pengambilan->get_ppic)
                                                    {{ $data->pengambilan->get_ppic->nama }}
                                                    @endif</td>
                                                <td>PENGAMBILAN</td>
                                                <td>PENGAMBILAN</td>
                                                @endif
                                                </td>
                                                <td>{{ $data->no_ref }}</td>
                                                <td>{{ $data->qty_in }}</td>
                                                <td>{{ $data->qty_out }}</td>
                                                <td>{{ $data->total_stok }}</td>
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