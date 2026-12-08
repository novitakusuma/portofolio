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
				<h4 class="page-title">SKU</h4>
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
						<a href="#">SKU</a>
					</li>
					<li class="separator">
						<i class="flaticon-right-arrow"></i>
					</li>
					<li class="nav-item">
						<a href="{!! route('sku.index') !!}">Tabel SKU</a>
					</li>
				</ul>
			</div>
            <div class="row">
				<div class="col-md-12">
                    <div class="card">
                        <div class="card-header">
                            <div class="d-flex align-items-center">
                                <h4 class="card-title">Tabel SKU</h4>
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
                                                <th style="width: 10%">Kode Line</th>
                                                <th style="width: 10%">Nama Line</th>
                                                <th>Kode Item</th>
                                                <th>Nama Barang</th>
                                                <th>Nomor Urut</th>
                                                <th>Nomor SKU</th>
                                                <!-- <th>Action</th> -->
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($datas as $i => $data)
                                                <tr>
                                                    <td>{{ $datas->firstItem() + $i }}</td>
                                                    <td>{{ $data->get_line->code }}</td>
                                                    <td>{{ $data->get_line->division->code }}-{{ $data->get_line->description }}</td>
                                                    <td>{{ $data->get_brg->get_nama_barang->name }}</td>
                                                    <td>{{ $data->get_brg->get_nama_barang->get_klasifikasi2->get_klasifikasi1->code }}{{ $data->get_brg->get_nama_barang->get_klasifikasi2->code }}{{ $data->get_brg->get_nama_barang->code }}</td>
                                                    <td>{{ $data->no_urut }}</td>
                                                    <td>{{ $data->kode_sku }}</td>
                                                    <!-- <td>
                                                        <a href="{{ route('sku.show', $data['id']) }}" class="btn btn-success m-r-2 btn-xs" title="view" class="fa fa-fw ion-eye"><i class="fa fa-fw fa-eye"> </i>History</a>
                                                    </td> -->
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