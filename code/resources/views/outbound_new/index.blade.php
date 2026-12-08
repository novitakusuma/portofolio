@extends('layouts.master')
@section('content')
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
						<a href="#">Outbound Barang</a>
					</li>
					<li class="separator">
						<i class="flaticon-right-arrow"></i>
					</li>
					<li class="nav-item">
						<a href="{!! route('data_outbound_new') !!}">Tabel Outbound Barang</a>
					</li>
				</ul>
			</div>
            @php $key = isset($_GET['q'])?$_GET['q'] : null @endphp
            <div class="row">
				<div class="col-md-12">
                    <div class="card">
                        <div class="card-header">
                            <div class="d-flex align-items-center">
                                <h4 class="card-title">Tabel Outbound Barang</h4>
                            </div>
                        </div>
                        <div class="card-body">
                            <form action="{{ url('/cari_outbound_new') }}" method="get">
                                <div class="input-group input-group-sm">
                                    <input type="text" class="form-control" name="q" value="{{$key}}" autocomplete="off">
                                    <span class="input-group-btn">
                                        <button type="submit" class="btn btn-info btn-flat">Go</button>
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
                                                <th style="width: 15%">Tgl Pengambilan</th>
                                                <th style="width: 15%">Nomor Pengambilan</th>
                                                <th style="width: 20%">Nama Barang</th>
                                                <th style="width: 10%">Diminta</th>
                                                <th style="width: 10%">Departemen</th>
                                                <th style="width: 5%">Qty Pengambilan</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($datas as $i => $data)
                                                <tr>
                                                    <td>{{ $datas->firstItem() + $i }}</td>
                                                    <td>{{ $data->get_parent->tgl_pengambilan }}</td>
                                                    <td>{{ $data->get_parent->no_pengambilan }}</td>
                                                    <td>{{ nm_brg_new($data->id_barang) }}</td>
                                                    <td>{{ $data->get_parent->get_ppic->nama }}</td>
                                                    <td>{{ $data->get_parent->get_kode_line->code }}</td>
                                                    <td>{{ $data->qty_pengambilan }}</td>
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