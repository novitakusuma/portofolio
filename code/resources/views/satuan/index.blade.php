@extends('layouts.master')
@section('content')
@php 
    $key = isset($_GET['q'])?$_GET['q'] : null 
@endphp
<div class="main-panel">
    <div class="content">
        <div class="page-inner">
			<div class="page-header">
				<h4 class="page-title">Satuan Barang</h4>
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
						<a href="{!! route('satuan.index') !!}">Tabel Satuan Barang</a>
					</li>
				</ul>
			</div>
            <div class="row">
				<div class="col-md-12">
                    <div class="card">
                        <div class="card-header">
                            <div class="d-flex align-items-center">
                                <h4 class="card-title">Tabel Satuan Barang</h4>
                                <button class="btn btn-primary btn-round ml-auto btn-sm" data-toggle="modal" data-target="#addRowModal"> Tambah Data </button>
                            </div>
                        </div>
                        <div class="card-body">
                            <form action="{{ url('/cari_satuan') }}" method="get">
                                <div class="input-group">
                                    <input type="text" class="form-control form-control-sm" name="q" value="{{$key}}" autocomplete="off" placeholder="Pencarian...">
                                    <span class="input-group-btn">
                                        <button type="submit" class="btn btn-info btn-flat btn-sm">Go</button>
                                    </span>
                                </div>
                            </form>
                            <br>
                            <div class="modal fade" id="addRowModal" role="dialog" aria-hidden="true">
                                <div class="modal-dialog" role="document">
                                    <div class="modal-content">
                                        <form action="{{ route('satuan.store') }}" method="post">
                                            {{ csrf_field() }}
                                            <div class="modal-header no-bd">
                                                <h5 class="modal-title">
                                                    <span class="fw-mediumbold"> Tambah Data </span>
                                                </h5>
                                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                    <span aria-hidden="true">&times;</span>
                                                </button>
                                            </div>
                                            <div class="modal-body">
                                                <div class="row">
                                                    <div class="col-sm-12">
                                                        <div class="form-group ">
                                                            <label for="nama_satuan">Nama Satuan</label>
                                                            <input name="nama_satuan" type="text" class="form-control" placeholder="Nama Satuan" value="" autocomplete="off">
                                                        </div>
							                        </div>
                                                    <div class="col-sm-12">
                                                        <div class="form-group ">
                                                            <label for="simbol_satuan">Simbol Satuan</label>
                                                            <input name="simbol_satuan" type="text" class="form-control" placeholder="Simbol Satuan" value="" autocomplete="off">
                                                        </div>
							                        </div>
                                                </div>
                                            </div>
                                            <div class="modal-footer no-bd">
                                                <button type="submit" class="btn btn-primary" onclick="if (!confirm('Simpan data ini?')) { return false }">Simpan</button>
                                                <button type="button" class="btn btn-danger" data-dismiss="modal">Tutup</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                            @foreach($datas as $data)
                                <div class="modal fade" id="edit_{{$data->id}}" role="dialog" aria-hidden="true">
                                    <div class="modal-dialog" role="document">
                                        <div class="modal-content">
                                            <form action="{{ route('satuan.update', $data->id) }}" method="post">
                                                {{ csrf_field() }}
                                                {{ method_field('put') }}
                                                <div class="modal-header no-bd">
                                                    <h5 class="modal-title">
                                                        <span class="fw-mediumbold"> Ubah Data </span>
                                                    </h5>
                                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                        <span aria-hidden="true">&times;</span>
                                                    </button>
                                                </div>
                                                <div class="modal-body">
                                                    <div class="row">
                                                        <div class="col-sm-12">
                                                            <div class="form-group ">
                                                                <label for="nama_satuan">Nama Satuan</label>
                                                                <input name="nama_satuan" value="{{$data->nama_satuan}}" type="text" class="form-control" placeholder="Nama Satuan" value="" autocomplete="off">
                                                            </div>
                                                        </div>
                                                        <div class="col-sm-12">
                                                            <div class="form-group ">
                                                                <label for="simbol_satuan">Simbol Satuan</label>
                                                                <input name="simbol_satuan" value="{{$data->simbol_satuan}}" type="text" class="form-control" placeholder="Simbol Satuan" value="" autocomplete="off">
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="modal-footer no-bd">
                                                    <button type="submit" class="btn btn-primary" onclick="if (!confirm('Ubah data ini?')) { return false }">Simpan</button>
                                                    <button type="button" class="btn btn-danger" data-dismiss="modal">Tutup</button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                            @if($datas->count()>0)
                                <div class="table-responsive">
                                    <table class="table table-striped table-hover" id="tb_satuan">
                                        <thead>
                                            <tr>
                                                <th>No. </th>
                                                <th>Nama Satuan</th>
                                                <th>Simbol Satuan</th>
                                                <th>Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($datas as $i => $data)
                                                <tr>
                                                    <td>{{ $datas->firstItem() + $i }}</td>
                                                    <td>{!! $data['nama_satuan'] !!}</td>
                                                    <td>{!! $data['simbol_satuan'] !!}</td>
                                                    <td style="white-space: nowrap;">
                                                        <div style="display: flex; align-items: center; gap: 5px;">
                                                            <form width="100px" action="{{ route('satuan.destroy', $data->id) }}" method="post"> 
                                                                {{ csrf_field() }}
                                                                {{ method_field('delete') }}
                                                                <button type="button" class="btn btn-xs btn-warning" data-toggle="modal" data-target="#edit_{{$data->id}}" title="Ubah data">Ubah</button>
                                                                <button class="btn btn-danger btn-xs" type="submit" onclick="if (!confirm('Hapus data ini?')) { return false }">Hapus</button>  
                                                            </form>
                                                        </div>
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                                <div class="table-bar">
                                    <small>Showing {{$datas->count()}} data; {{$datas->currentpage()}} of {{$datas->lastPage()}} page</small>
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
@stop
