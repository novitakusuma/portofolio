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
				<h4 class="page-title">Lines</h4>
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
						<a href="{!! route('lines.index') !!}">Tabel Lines</a>
					</li>
				</ul>
			</div>
            <div class="row">
				<div class="col-md-12">
                    <div class="card">
                        <div class="card-header">
                            <div class="d-flex align-items-center">
                                <h4 class="card-title">Tabel Lines</h4>
                            </div>
                            <div class="d-flex align-items-center">
                                <button class="btn btn-primary btn-round ml-auto btn-sm" data-toggle="modal" data-target="#addRowModal"> Tambah Data </button>
                            </div>
                        </div>
                        <div class="card-body">
                            <form action="{{ url('/cari_line') }}" method="get">
                                <div class="input-group">
                                    <div class="input-group-btn">
                                        <select name="cari" class="btn btn-info btn-sm">
                                            <option value="code" class="btn btn-default" @if ($cari=='code')selected @endif> Kode Line </option>
                                            <option value="description" class="btn btn-default" @if ($cari=='description')selected @endif> Nama Line </option>
                                        </select>
                                    </div>
                                    <input type="text" class="form-control form-control-sm" name="q" value="{{$text}}" autocomplete="off">
                                    <span class="input-group-btn">
                                        <button type="submit" class="btn btn-info btn-flat btn-sm">Go</button>
                                    </span>
                                </div>
                            </form>
                            <div class="modal fade" id="addRowModal" role="dialog" aria-hidden="true">
                                <div class="modal-dialog" role="document">
                                    <div class="modal-content">
                                        <form action="{{route('lines.store')}}" method="post">
                                            {{ csrf_field() }}
                                            <div class="modal-header no-bd">
                                                <h5 class="modal-title">
                                                    <span class="fw-mediumbold"> TAMBAH DATA</span>
                                                </h5>
                                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                    <span aria-hidden="true">&times;</span>
                                                </button>
                                            </div>
                                            <div class="modal-body">
                                                <div class="row">
                                                    <div class="col-sm-12">
                                                        <div class="form-group ">
                                                            <label for="divisi">DIVISI</label>
                                                            <select class="form-control id_nm select2" style="width:100%" name="divisi_id" id="divisi">
                                                                <option value="">Pilih Divisi</option>
                                                                @foreach ($divisions as $divisi)
                                                                <option value="{{$divisi->id}}">{{$divisi->code}}</option>
                                                                @endforeach
                                                            </select>
                                                        </div>
							                        </div>
                                                    <div class="col-sm-12">
                                                        <div class="form-group ">
                                                            <label for="nama">KODE LINE</label>
                                                            <input name="code" type="text" class="form-control" placeholder="Kode Line" value="" autocomplete="off">
                                                        </div>
							                        </div>
                                                    <div class="col-sm-12">
                                                        <div class="form-group ">
                                                            <label for="nama">NAMA LINE</label>
                                                            <input name="description" type="text" class="form-control" placeholder="Nama Line" value="" autocomplete="off">
                                                        </div>
							                        </div>
                                                </div>
                                            </div>
                                            <div class="modal-footer no-bd">
                                                <button type="submit" class="btn btn-primary">Simpan</button>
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
                                            <form action="{{ route('lines.update', $data->id) }}" method="post">
                                                {{ csrf_field() }}
                                                {{ method_field('put') }}
                                                <div class="modal-header no-bd">
                                                    <h5 class="modal-title">
                                                        <span class="fw-mediumbold"> UBAH DATA</span>
                                                    </h5>
                                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                        <span aria-hidden="true">&times;</span>
                                                    </button>
                                                </div>
                                                <div class="modal-body">
                                                    <div class="row">
                                                        <div class="col-sm-12">
                                                            <div class="form-group ">
                                                                <label for="divisi">DIVISI</label>
                                                                <select class="form-control id_nm select2" style="width:100%" name="divisi_id" id="divisi">
                                                                    <option value="">Pilih Divisi</option>
                                                                    @foreach ($divisions as $divisi)
                                                                    <option value="{!! $divisi->id !!}" @if($divisi->id == $data->division_id) selected @endif>{!! $divisi->name !!}</option>
                                                                    @endforeach
                                                                </select>
                                                            </div>
                                                        </div>
                                                        <div class="col-sm-12">
                                                            <div class="form-group ">
                                                                <label for="nama">KODE LINE</label>
                                                                <input name="code" value="{{$data->code}}" type="text" class="form-control" placeholder="Kode Line" value="" autocomplete="off">
                                                            </div>
                                                        </div>
                                                        <div class="col-sm-12">
                                                            <div class="form-group ">
                                                                <label for="nama">NAMA LINE</label>
                                                                <input name="description" value="{{$data->description}}" type="text" class="form-control" placeholder="Nama Line" value="" autocomplete="off">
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
                                    <table class="table table-striped table-hover" id="tb_line">
                                        <thead>
                                            <tr>
                                                <th>No. </th>
                                                <th>Kode Line</th>
                                                <th>Nama Line</th>
                                                <th>Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($datas as $i => $data)
                                                <tr>
                                                    <td>{{ $datas->firstItem() + $i }}</td>
                                                    <td>{!! $data['code'] !!}</td>
                                                    <td>{{$data['division']['name']."-".$data['description']}}</td>
                                                    <td style="white-space: nowrap;">
                                                        <div style="display: flex; align-items: center; gap: 5px;">
                                                            <form width="100px" action="{{route('lines.destroy', $data->id)}}" method="post"> 
                                                                {{ csrf_field() }}
                                                                {{ method_field('delete') }}
                                                                <button type="button" class="btn btn-xs btn-warning" data-toggle="modal" data-target="#edit_{{$data->id}}" title="Ubah data">Ubah</button>
                                                                <button class="btn btn-danger btn-xs" type="submit" onclick="if (!confirm('Hapus Line ?')) { return false }">Hapus</button>  
                                                            </form>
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