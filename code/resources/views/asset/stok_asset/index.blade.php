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
				<h4 class="page-title">Stok Asset</h4>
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
						<a href="{!! route('stok.index') !!}">Tabel Stok Asset</a>
					</li>
				</ul>
			</div>
            <div class="row">
				<div class="col-md-12">
                    <div class="card">
                        <div class="card-header">
                            <div class="d-flex align-items-center">
                                <h1 class="card-title">Tabel Stok Asset </h1>
                            </div> 
                            <div class="d-flex align-items-center">
                                <a href="{!! route('stok.create') !!}" class="btn btn-primary btn-round ml-auto btn-sm">Tambah Data Baru</a>
                            </div> 
                        </div>
                        <div class="card-body">
                            <form action="{{ url('/cari_barang') }}" method="get">
                                <div class="input-group">
                                    <div class="input-group-btn">
                                        <select name="sortby" id="sortby" class="btn btn-warning btn-sm">
                                            <option value="">--Sort by stok--</option>
                                            <option value="stok_terbanyak" class="btn btn-default" @if(request()->get('sortby') == 'stok_terbanyak')selected @endif>Stok Terbanyak</option>
                                            <option value="stok_terendah" class="btn btn-default" @if(request()->get('sortby') == 'stok_terendah')selected @endif>Stok Terendah</option>
                                            <option value="stok_minimum" class="btn btn-default" @if(request()->get('sortby') == 'stok_minimum')selected @endif>Stok Minimum</option>
                                        </select>
                                        <select name="cari" class="btn btn-info btn-sm">
                                            <option value="code" class="btn btn-default" @if (request()->get('cari') == 'code')selected @endif > Kode Item Barang </option>
                                            <option value="nama" class="btn btn-default" @if (request()->get('cari') == 'nama')selected @endif > Nama Barang</option>
                                        </select>
                                    </div>
                                    <input type="text" class="form-control form-control-sm" name="q" value="{{$key}}" autocomplete="off">
                                    <span class="input-group-btn">
                                        <button type="submit" class="btn btn-info btn-flat btn-sm">Go</button>
                                    </span>
                                </div>
                            </form>
                            
                            @if($datas->count()>0)
                                <div class="table-responsive">
                                    <table class="table table-striped table-hover" id="tb_line">
                                        <thead>
                                            <tr>
                                                <th style="width: 5%">#</th>
                                                <th style="width: 10%">Kode Item</th>
                                                <th style="width: 25%">Item Description</th>
                                                <th style="width: 15%">Kategori</th>
                                                <th style="width: 15%">Total Barang</th>
                                                <th style="width: 15%">Last Order</th>
                                                <th style="width: 15%">Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($datas as $i => $data)
                                                <tr>
                                                    <td>{{ $datas->firstItem() + $i }}</td>
                                                    <td>{{ $data->kode_item }} </td>
                                                    <td>{{ $data->name }}</td>
                                                    @if($data->kategori == 1)
                                                    <td>ASSET</td>
                                                    @else
                                                    <td>STOK</td>
                                                    @endif
                                                    @if($data->kategori == 1)
                                                    <td>{{ $data->total_asset.' / '.$data->get_sat->nama_satuan }}</td>
                                                    @else
                                                    <td>{{ $data->qty_barang.' / '.$data->get_sat->nama_satuan }}</td>
                                                    @endif
                                                    <td>
                                                        @if($data->last_order == null) 
                                                            - 
                                                        @else 
                                                            {{ $data->last_order }}
                                                        @endif
                                                    </td>
                                                    <td style="white-space: nowrap;">
                                                        <div style="display: flex; align-items: center; gap: 5px;">
                                                            <form width="100px" action="{{ route('stok.destroy', $data->id) }}" method="post"> 
                                                                {{ csrf_field() }}
                                                                {{ method_field('delete') }}
                                                                <a href="{{ route('stok.show', $data['id']) }}" class="btn btn-success m-r-2 btn-xs" title="view" class="fa fa-fw ion-eye">History</a>
                                                                @if($data->kategori == 1)
                                                                    <a href="{{ route('show_asset', $data['id']) }}" class="btn btn-primary m-r-2 btn-xs" title="view" class="fa fa-fw ion-eye">Asset Tersedia</a>
                                                                @endif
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
<script>
    $('.select2').select2({ 
        width: '100%' 
    });

    $('#nama_barang').hide();
    $('#satuan_barang').hide();
    $('#qty_barang').hide();
    $('#qty_minimum').hide();
    $('#masa_pakai').hide();
    $('#nomor_asset').hide();
    $('#jenis_barang').hide();
    $('#sn').hide();
    $('#service').hide();
    $('#lama_service').hide();
    $('#pajak').hide();
    $('#tanggal_pajak').hide();
    $('#kondisi_barang').hide();
    $('#detail_barang').hide();
    $('#sn').hide();

    $('#kategori_barang').on('change', function() {
    if($(this).val() === "0"){
        $('#qty_barang').show();
        $('#qty_minimum').show();
        $('#masa_pakai').show();
        $('#nomor_asset').hide();
        $('#jenis_barang').show();
        $('#sn').hide();
        $('#nama_barang').show();
        $('#satuan_barang').show();
        $('#service').hide();
        $('#lama_service').hide();
        $('#pajak').hide();
        $('#tanggal_pajak').hide();
        $('#detail_barang').hide();
        $('#sn').hide();
        $('#kondisi_barang').hide();
    }else if($(this).val() === "1"){
        $('#qty_barang').hide();
        $('#qty_minimum').hide();
        $('#masa_pakai').hide();
        $('#nomor_asset').show();
        $('#jenis_barang').hide();
        $('#sn').show();
        $('#nama_barang').show();
        $('#satuan_barang').show();
        $('#service').show();
        $('#lama_service').show();
        $('#pajak').show();
        $('#tanggal_pajak').show();
        $('#kondisi_barang').show();
        $('#detail_barang').show();
        $('#keterangan_barang').hide();
        $('#sn').show();
    }
    });

    window.onload = function(){
        $("#barang").change(function () {
            var ambilNomorAsset = $("#barang-"+this.value).data('next_nomor_asset');
            $("#next_nomor_asset").val(ambilNomorAsset);
        });
    }
</script>
@stop