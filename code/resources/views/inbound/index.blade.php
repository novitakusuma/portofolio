@extends('layouts.master')
@section('content')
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
						<a href="#">Inbound Barang</a>
					</li>
					<li class="separator">
						<i class="flaticon-right-arrow"></i>
					</li>
					<li class="nav-item">
						<a href="{!! route('data_inbound') !!}">Tabel Inbound Barang</a>
					</li>
				</ul>
			</div>
            @php $key = isset($_GET['q'])?$_GET['q'] : null @endphp
            <div class="row">
				<div class="col-md-12">
                    <div class="card">
                        <div class="card-header">
                            <div class="d-flex align-items-center">
                                <h4 class="card-title">Tabel Inbound Barang</h4>
                                <a href="{!! route('permintaan.create') !!}" class="btn btn-primary btn-round ml-auto btn-sm">Buat Permintaan Barang</a>
                            </div>
                        </div>
                        <div class="card-body">
                            <form action="{{ url('/cari_inbound') }}" method="get">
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
                                                <th style="width: 10%">Nama Barang</th>
                                                <th style="width: 10%">Nomor Permintaan</th>
                                                <th>Diminta</th>
                                                <th>Departemen</th>
                                                <th>Qty Permintaan</th>
                                                <th>Qty Diterima</th>
                                                <th>Tgl Diterima</th>
                                                <th style="width:15%">Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($datas as $i => $data)
                                                <tr>
                                                    <td>{{ $datas->firstItem() + $i }}</td>
                                                    <td>{{ nm_brg($data->id_barang) }}</td>
                                                    <td>{{ $data->get_parent->no_permintaan }}</td>
                                                    <td>{{ $data->get_parent->diminta_oleh }}</td>
                                                    <td>{{ $data->get_parent->departemen }}</td>
                                                    <td>{{ $data->qty_permintaan }}</td>
                                                    <td>{{ $data->qty_terima }}</td>
                                                    <td>{{ tgl_in_out($data->id_barang, $data->get_parent->no_permintaan) }}</td>
                                                    <td>
                                                        @if($data->acc && !$data->closed && $data->qty_permintaan > $data->qty_terima)
                                                            <button class="btn btn-xs btn-primary" data-toggle="modal" data-target="#inbound_{{$data->id}}">Inbound</button> 
                                                            <a class="btn btn-xs btn-danger" onclick="if(!confirm('Yakin item ini ditolak ?')) { return false }" href="{{ route('tolak_list', $data->id)}}">Ditolak</a> 
                                                            <a class="btn btn-xs btn-warning" onclick="if(!confirm('Yakin item ini closed ? \n seletah diclosed permintaan selesai')) { return false }" href="{{ route('closed_list', $data->id)}}">Closing</a>
                                                        @elseif(!$data->acc) 
                                                            <span class="btn btn-xs btn-danger"> Ditolak </span>
                                                        @else 
                                                            <label for="selsai">Selesai</label>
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
@foreach($datas as $dt_inbound)
    <div class="modal fade" id="inbound_{{$dt_inbound->id}}">
        <div class="modal-dialog">
            <div class="modal-content">
                <form role="form" action="{{ route('inbound_post', $dt_inbound->id) }}" method="post">
                    <div class="modal-header no-bd">
                        <h5 class="modal-title">
                            <span class="fw-mediumbold"> FORM PENGISIAN BARANG DITERIMA</span>
                        </h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        {{ csrf_field() }}
                        {{ method_field('put') }}
                        <div class="box-body">
                            <div class="row">
                                <div class="col-md-12">
                                <input type="hidden" name="id_brg" value="{{ $dt_inbound->id_barang }}">
                                <input type="hidden" name="no_ref" value="{{ $dt_inbound->get_parent->no_permintaan }}">
                                    <div class="form-group">
                                        <label for="nama_brg">NAMA BARANG</label>
                                        <input type="text" class="form-control" value="{{$dt_inbound->nama_item}}" readonly>
                                    </div>
                                    <div class="form-group">
                                        <label for="qty_permintaan">QTY TERSEDIA</label>
                                        <input type="text" class="form-control" value="{{get_brg($dt_inbound->id_barang)['qty_barang']}}" readonly>
                                    </div>
                                    <div class="form-group">
                                        <label for="qty_permintaan">QTY PERMINTAAN</label>
                                        <input type="text" class="form-control" value="{{$dt_inbound->qty_permintaan}}" readonly>
                                    </div>
                                    <div class="form-group">
                                        <label for="qty_terima">QTY DITERIMA</label>
                                        <input type="number" min="0" max="{!!$dt_inbound->qty_permintaan!!}" class="form-control" value="{{$dt_inbound->qty_terima}}" name="inbound">
                                    </div>
                                    <div class="form-group">
                                        <label for="satuan">SATUAN</label>
                                        <input type="text" class="form-control" value="{{$dt_inbound->sat_item}}" readonly>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="submit" class="btn btn-primary" onclick="if (!confirm('Data ini akan di tambah ke stok barang \nanda yakin akan inbound ?')) { return false }">Simpan</button>
                        <button type="button" class="btn btn-danger" data-dismiss="modal">Tutup</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endforeach
@endsection
@section('js')
<script >
    $('.select2').select2({ 
        width: '100%' 
    });
</script> 
@stop