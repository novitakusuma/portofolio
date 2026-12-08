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
				<h4 class="page-title">Stok Barang</h4>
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
				</ul>
			</div>
            <div class="row">
				<div class="col-md-12">
                    <div class="card">
                        <div class="card-header">
                            <div class="d-flex align-items-center">
                                <h4 class="card-title">Tabel Stok Barang </h4>
                            </div> 
                            <div class="d-flex align-items-center">
                                <!-- <button class="btn btn-primary btn-round ml-auto btn-sm" data-toggle="modal" data-target="#addRowModal"> Tambah Data </button> -->
                                <!-- <button class="btn btn-warning btn-round ml-auto btn-sm" data-toggle="modal" data-target="#addRowModal2"> Tambah Data Baru</button> -->
                                <a href="{!! route('stok.create') !!}" class="btn btn-primary btn-round ml-auto btn-sm">Tambah Data Baru</a>
                            </div> 
                        </div>
                        <div class="card-body">
                            <form action="{{ url('/cari_stok_pabrik') }}" method="get">
                                <div class="input-group">
                                    <div class="input-group-btn">
                                        <select name="sortby" id="sortby" class="btn btn-warning btn-sm">
                                            <option value="">--Sort by stok--</option>
                                            <option value="stok_terbanyak" class="btn btn-default" @if(request()->get('sortby') == 'stok_terbanyak')selected @endif>Stok Terbanyak</option>
                                            <option value="stok_terendah" class="btn btn-default" @if(request()->get('sortby') == 'stok_terendah')selected @endif>Stok Terendah</option>
                                            <option value="stok_minimum" class="btn btn-default" @if(request()->get('sortby') == 'stok_minimum')selected @endif>Stok Minimum</option>
                                        </select>
                                        <select name="cari" class="btn btn-info btn-sm">
                                            <option value="code" class="btn btn-default" @if (request()->get('cari') == 'code')selected @endif > Kode Barang</option>
                                            <option value="nama" class="btn btn-default" @if (request()->get('cari') == 'nama')selected @endif > Nama Barang</option>
                                        </select>
                                    </div>
                                    <input type="text" class="form-control form-control-sm" name="q" value="{{$key}}" autocomplete="off">
                                    <span class="input-group-btn">
                                        <button type="submit" class="btn btn-info btn-flat btn-sm">Go</button>
                                    </span>
                                </div>
                            </form>
                            <br>
                            <!-- <div class="modal fade" id="addRowModal" role="dialog" aria-hidden="true">
                                <div class="modal-dialog" role="document">
                                    <div class="modal-content">
                                        <form action="{{ route('stok.store') }}" method="post">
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
                                                            <label for="nama_barang">Kode Item - Nama Barang</label>
                                                            <select name="barang" style="width:100%" class="form-control select2">
                                                                <option value="">Pilih Barang</option>
                                                                @foreach($items as $barang)
                                                                <option value="{!! $barang->id !!}">{!! $barang->kode_item_sku !!} - {!! $barang->nama_item !!}</option>
                                                                @endforeach
                                                            </select>
                                                        </div>
							                        </div>
                                                    <div class="col-sm-12">
                                                        <div class="form-group ">
                                                            <label for="jenis_barang">Jenis Barang</label>
                                                            <select name="jenis_barang" style="width:100%" class="form-control">
                                                                <option value="">Pilih Jenis Barang</option>
                                                                <option value="Import">Import</option>
                                                                <option value="Lokal">Lokal</option>
                                                            </select>
                                                        </div>
							                        </div>
                                                    <div class="col-sm-12">
                                                        <div class="form-group ">
                                                            <label for="qty">Qty Barang</label>
                                                            <input name="qty_barang" type="number" class="form-control" min="0" placeholder="Qty Barang" value="0" autocomplete="off">
                                                        </div>
							                        </div>
                                                    <div class="col-sm-12">
                                                        <div class="form-group ">
                                                            <label for="qty">Qty Minimum</label>
                                                            <input name="qty_minimum" type="number" class="form-control" min="0" placeholder="Qty Minimum Barang" value="0" autocomplete="off">
                                                        </div>
							                        </div>
                                                    <div class="col-sm-12">
                                                        <div class="form-group ">
                                                            <label for="satuan">Satuan Barang</label>
                                                            <select name="satuan" style="width:100%" class="form-control select2">
                                                                <option value="">Pilih Satuan</option>
                                                                @foreach($satuan as $sat)
                                                                <option value="{!! $sat->id !!}">{!! $sat->nama_satuan !!}</option>
                                                                @endforeach
                                                            </select>
                                                        </div>
							                        </div>
                                                    <div class="col-sm-12">
                                                        <div class="form-group ">
                                                            <label for="satuan">Masa Pakai</label>
                                                            <select name="masa_pakai" style="width:100%" class="form-control">
                                                                <option value="">Pilih Masa Pakai</option>
                                                                @foreach($masa_pakai as $masapakai)
                                                                <option value="{!! $masapakai->id !!}">{!! $masapakai->duration !!}</option>
                                                                @endforeach
                                                            </select>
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
                            </div> -->

                            <!-- tambah data barang baru dari klasifikasi -->
                            <!-- <div class="modal fade" id="addRowModal2" role="dialog" aria-hidden="true">
                                <div class="modal-dialog" role="document">
                                    <div class="modal-content">
                                        <form action="{{ route('stok.store') }}" method="post">
                                            {{ csrf_field() }}
                                            <div class="modal-header no-bd">
                                                <h5 class="modal-title">
                                                    <span class="fw-mediumbold"> Tambah Data Baru </span>
                                                </h5>
                                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                    <span aria-hidden="true">&times;</span>
                                                </button>
                                            </div>
                                            <div class="modal-body">
                                                <div class="row">
                                                    <div class="col-sm-12">
                                                        <div class="form-group">
                                                            <label for="klasifikasi_satu">Klasifikasi 1:</label>
                                                            <select name="klasifikasi_satu_id" class="form-control klasifikasi_satu select2" id="klasifikasi_satu" data-plugin="selectpicker" data-live-search="true" required>
                                                                <option value="">Pilih Klasifikasi Satu</option>
                                                                @foreach ($klasifikasi_satu as $satu)
                                                                <option value="{{$satu->id}}">{{$satu->code}} - {{$satu->name}}</option>
                                                                @endforeach
                                                            </select>
                                                        </div>
                                                    </div>
                                                    <div class="col-sm-12">
                                                        <div class="form-group">
                                                            <label for="klasifikasi_dua">Klasifikasi 2:</label>
                                                            <select name="klasifikasi_dua_id" class="form-control klasifikasi_dua select2" id="klasifikasi_dua" required>
                                                            
                                                            </select>
                                                        </div>
                                                    </div>
                                                    <div class="col-sm-12">
                                                        <div class="form-group">
                                                            <label>Nama Item</label>
                                                            <input name="nama_item" type="text" class="form-control" autocomplete="off" placeholder="Nama Item" required>
                                                        </div>
                                                    </div>
                                                    <div class="col-sm-12">
                                                        <div class="form-group ">
                                                            <label for="jenis_barang">Jenis Barang</label>
                                                            <select name="jenis_barang" style="width:100%" class="form-control">
                                                                <option value="">Pilih Jenis Barang</option>
                                                                <option value="Import">Import</option>
                                                                <option value="Lokal">Lokal</option>
                                                            </select>
                                                        </div>
							                        </div>
                                                    <div class="col-sm-12">
                                                        <div class="row">
                                                            <div class="col-sm-6">
                                                                <div class="form-group ">
                                                                    <label for="qty">Qty Barang</label>
                                                                    <input name="qty_barang" type="number" class="form-control" min="0" placeholder="Qty Barang" value="0" autocomplete="off">
                                                                </div>
                                                            </div>
                                                            <div class="col-sm-6">
                                                                <div class="form-group ">
                                                                    <label for="qty">Qty Minimum</label>
                                                                    <input name="qty_minimum" type="number" class="form-control" min="0" placeholder="Qty Minimum Barang" value="0" autocomplete="off">
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-sm-12">
                                                        <div class="form-group ">
                                                            <label for="satuan">Satuan Barang</label>
                                                            <select name="satuan" style="width:100%" class="form-control select2">
                                                                <option value="">Pilih Satuan</option>
                                                                @foreach($satuan as $sat)
                                                                <option value="{!! $sat->id !!}">{!! $sat->nama_satuan !!}</option>
                                                                @endforeach
                                                            </select>
                                                        </div>
							                        </div>
                                                    <div class="col-sm-12">
                                                        <div class="form-group ">
                                                            <label for="satuan">Masa Pakai</label>
                                                            <select name="masa_pakai" style="width:100%" class="form-control">
                                                                <option value="">Pilih Masa Pakai</option>
                                                                @foreach($masa_pakai as $masapakai)
                                                                <option value="{!! $masapakai->id !!}">{!! $masapakai->duration !!}</option>
                                                                @endforeach
                                                            </select>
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
                            </div> -->
                            @foreach($datas as $data)
                                <div class="modal fade" id="edit_{{$data->id}}" role="dialog" aria-hidden="true">
                                    <div class="modal-dialog" role="document">
                                        <div class="modal-content">
                                            <form action="{{ route('stok.update', $data->id) }}" method="post">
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
                                                                <label for="nama_barang">Kode Item - Nama Barang</label>
                                                                <select name="barang" style="width:100%" class="form-control" readonly>
                                                                    @foreach($items as $barang)
                                                                    <option value="{!! $barang->id !!}" @if($barang->id == $data->id) selected @endif>{!! $barang->kode_item_sku !!} - {!! $barang->nama_item !!}</option>
                                                                    @endforeach
                                                                </select>
                                                            </div>
                                                        </div>
                                                        <div class="col-sm-12">
                                                            <div class="form-group ">
                                                                <label for="jenis_barang">Jenis Barang</label>
                                                                <select name="jenis_barang" class="form-control" id="jenis_barang">
                                                                    <option value="Import" @if($data->jenis_barang == "Import") selected @endif>Import</option>
                                                                    <option value="Lokal" @if($data->jenis_barang == "Lokal") selected @endif>Lokal</option>
                                                                </select>
                                                            </div>
                                                        </div>
                                                        <div class="col-sm-12">
                                                            <div class="form-group ">
                                                                <label for="qty">Qty Barang</label>
                                                                <input name="qty_barang" type="number" class="form-control" min="0" placeholder="Qty Barang" value="{{$data->qty_barang}}" autocomplete="off">
                                                            </div>
                                                        </div>
                                                        <div class="col-sm-12">
                                                            <div class="form-group ">
                                                                <label for="qty">Qty Minimum</label>
                                                                <input name="qty_minimum" type="number" class="form-control" min="0" placeholder="Qty Minimum Barang" value="{{$data->qty_minimum}}" autocomplete="off">
                                                            </div>
                                                        </div>
                                                        <div class="col-sm-12">
                                                            <div class="form-group ">
                                                                <label for="satuan">Satuan Barang</label>
                                                                <select name="satuan" style="width:100%" class="form-control select2">
                                                                    <option value="">Pilih Satuan</option>
                                                                    @foreach($satuan as $sat)
                                                                    <option value="{!! $sat->id !!}" @if($sat->id == $data->satuan) selected @endif>{!! $sat->nama_satuan !!}</option>
                                                                    @endforeach
                                                                </select>
                                                            </div>
                                                        </div>
                                                        <div class="col-sm-12">
                                                            <div class="form-group ">
                                                                <label for="satuan">Masa Pakai</label>
                                                                <select name="masa_pakai" style="width:100%" class="form-control">
                                                                    <option value="">Pilih Masa Pakai</option>
                                                                    @foreach($masa_pakai as $masapakai)
                                                                    <option value="{!! $masapakai->id !!}" @if($masapakai->id == $data->masa_pakai) selected @endif>{!! $masapakai->duration !!}</option>
                                                                    @endforeach
                                                                </select>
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
                                                <th style="width: 1%">#</th>
                                                <th style="width: 10%">Kode Item</th>
                                                <th style="width: 40%">Item Description</th>
                                                <th style="width: 100px">Quantity Minimum</th>
                                                <th style="width: 5%">Quantity</th>
                                                <th style="width: 100px">Last Order</th>
                                                <th style="width: 200px">Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($datas as $i => $data)
                                                <tr>
                                                    <td>{{ $datas->firstItem() + $i }}</td>
                                                    <td>{{ $data->kode_item_sku }} </td>
                                                    <td>{{ $data->name }}</td>
                                                    <td>{{ $data->qty_minimum.' / '.$data->get_sat->nama_satuan }}</td>
                                                    @if($data->qty_barang <= $data->qty_minimum) 
                                                        <td style="background-color:#ff4d4d"> {{ $data->qty_barang.' / '.$data->get_sat->nama_satuan }}</td>
                                                    @else
                                                        <td style="background-color:#00FF00"> {{ $data->qty_barang.' / '.$data->get_sat->nama_satuan }}</td>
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
                                                                <button type="button" class="btn btn-xs btn-warning" data-toggle="modal" data-target="#edit_{{$data->id}}" title="Ubah data">Ubah</button>
                                                                <!-- <button class="btn btn-danger btn-xs" type="submit" onclick="if (!confirm('Hapus data ini?')) { return false }">Hapus</button>   -->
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
<script >
    $('.select2').select2({ 
        width: '100%' 
    });

    function addDataKlaSatu() {
        $('#addModalKlaSatu').modal('show');
    }
    function addDataKlaDua() {
        $('#addModalKlaDua').modal('show');
    }
    function addDataKlaTiga() {
        $('#addModalKlaTiga').modal('show');
    }
    
    $('.select2').select2({
        width: '100%' 
    });

    function editModal(id, name, code, keterangan) {
        $('#EditModal').modal('show');
        $('#EditModal [name="id_klasifikasi"]').val(id);
        $('#EditModal [name="nama"]').val(name);
        $('#EditModal [name="kode"]').val(code);
        $('#EditModal [name="keterangan"]').val(keterangan);
    }

    $('.modal').on('shown.bs.modal', function () {
        $(this).find('.select2').select2({
            width: '100%',
            dropdownParent: $(this)
        });
    });

    $(document).on('change', '.klasifikasi_satu', function() {
        let klasifikasiSatu = $(this).val();
        let klasifikasiDua = $(".klasifikasi_dua");
        
        if (!klasifikasiSatu) {
            klasifikasiDua.empty();
            klasifikasiDua.append('<option value="">Pilih Klasifikasi Dua</option>');
            return;
        }
        
        klasifikasiDua.empty();
        klasifikasiDua.append('<option value="">Loading...</option>');
        
        $.ajax({
            url: '<?= route("klasifikasi.get.sub") ?>?id=' + klasifikasiSatu,
            type: 'GET',
            dataType: 'json', // Pastikan response dalam format JSON
            success: function(data) {
                console.log(data);
                klasifikasiDua.empty();
                klasifikasiDua.html('<option value="">Pilih Klasifikasi Dua</option>');
                if (data && data.data && data.data.length > 0) {
                    $.each(data.data, function(key, value) {
                        klasifikasiDua.append(
                            '<option value="' + value.id + '">' + value.code + " - " + value.name + '</option>'
                        );
                    });
                } else {
                    klasifikasiDua.html('<option value="">Pilih Klasifikasi Dua</option><option value="">Tidak ada data tersedia</option>');
                }
            },
            error: function(xhr, status, error) {
                console.error('Error:', error);
                klasifikasiDua.empty();
                klasifikasiDua.append('<option value="">Error memuat data</option>');
            }
        });
    });
    
    $(document).ready(function() {
        let klasifikasiDua = $(".klasifikasi_dua");
        klasifikasiDua.empty();
        klasifikasiDua.append('<option value="">Pilih Klasifikasi Dua</option>');
    });
</script>
@stop