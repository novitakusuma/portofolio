@extends('layouts.master')

@section('content')
{{Session::has('message')}}
<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
        <h1>
            STOK PABRIK
        </h1>
    </section>

    <!-- Main content -->
    <section class="content">
        @php 
            $key = isset($_GET['q'])?$_GET['q'] : null;
        @endphp
        <!-- Default box -->
        <div class="box">
            <div class="box-header with-border">
                <h3 class="box-title">TABEL STOK PABRIK</h3>
                <div class="box-tools pull-right">
                    <button type="button" class="btn btn-box-tool" data-widget="collapse" data-toggle="tooltip"
                        title="Collapse">
                        <i class="fa fa-minus"></i>
                    </button>
                    <button type="button" class="btn btn-box-tool" data-widget="remove" data-toggle="tooltip"
                        title="Remove">
                        <i class="fa fa-times">
                        </i>
                    </button>
                </div>
                @if($errors->any())
                <div class="alert alert-danger">
                    <strong>Whoops!</strong> There were some problems with your input.
                    <br />
                    <ul>
                        @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
                @endif
            </div>
            <div class="col-md-12">
                <form action="{{ url('/cari_stok_pabrik') }}" method="get">
                    <div class="col-md-4">
                        <select name="sortby" id="sortby" class="form-control">
                            <option value="">--sort by stok--</option>
                            <option value="stok_terbanyak" @if(request()->get('sortby') ==
                                    'stok_terbanyak')selected @endif>stok terbanyak</option>
                            <option value="stok_terendah" @if(request()->get('sortby') ==
                                    'stok_terendah')selected @endif>stok terendah</option>
                            <option value="stok_minimum" @if(request()->get('sortby') ==
                                    'stok_minimum')selected @endif>stok minimum minus</option>
                        </select>
                    </div>
                    <div class="input-group input-group-sm col-md-8">
                        <div class="input-group-btn">
                            <select name="cari" class="btn btn-warning">
                                <option value="nama" class="btn btn-default" @if (request()->get('cari') ==
                                    'nama')selected @endif > Nama Barang</option>
                                <option value="kode_item" class="btn btn-default" @if (request()->get('cari') ==
                                    'kode_item')selected @endif > Kode Item</option>
                            </select>
                        </div>
                        <input type="text" class="form-control" name="q" value="{{$key}}">
                        <span class="input-group-btn">
                            <button type="submit" class="btn btn-info btn-flat">Go</button>
                        </span>
                    </div>
                </form>
            </div>
            <div class="box-body table-responsive">
                <button type="button" class="btn btn-info margin" data-toggle="modal" data-target="#input-stok">
                    Tambah Stok Barang
                </button>
                <a type="button" class="btn btn-primary margin" href="{{url('downloadStok')}}">
                    <i class="fa fa-fw fa-print"></i>Download data Stok Barang
                </a>
                <table class="table table-bordered">
                    <tbody>
                        @if($datas->count()>0)
                        <tr>
                            <th style="width: 1%">#</th>
                            <th style="width: 10%">Kode Item</th>
                            <th style="width: 40%">Nama Barang</th>
                            <th style="width: 10%">Quantity Minimum</th>
                            <th style="width: 10%">Quantity</th>
                            <th style="width: 10%">Masa Pakai</th>
                            <th style="width: 20%">Action</th>
                        </tr>
                        @foreach($datas as $i => $data)
                        <tr>
                            <td>{{ $datas->firstItem() + $i }}</td>
                            <td>{{ $data->kode_item }}</td>
                            <td>{{ $data->nama_barang }}</td>
                            <td>{{ $data->qty_minimum.' / '.$data->get_sat->nama_satuan }}</td>
                            @if($data->qty_barang <= $data->qty_minimum) 
                                <td style="background-color:#FF0000"> {{ $data->qty_barang.' / '.$data->get_sat->nama_satuan }}</td>
                            @else
                                <td style="background-color:#00FF00"> {{ $data->qty_barang.' / '.$data->get_sat->nama_satuan }}</td>
                            @endif
                            <td>{{ $data->get_masa_pakai->notes }}</td>
                            <td>
                                <form width="20%" action="{{ route('stok_pabrik.destroy', $data->id) }}" method="post">
                                    <button type="button" class="btn btn-xs btn-warning" data-toggle="modal"
                                        data-target="#edit-obt_{{$data->id}}" title="edit data"><i
                                            class="fa fa-fw fa-pencil"></i>Ubah </button>
                                    <a href="{{ route('stok_pabrik.show', $data['id']) }}" class="btn btn-success m-r-2 btn-xs" title="view" class="fa fa-fw ion-eye"><i
                                            class="fa fa-fw fa-eye"> </i>History</a>
                                    {{ csrf_field() }}
                                    {{ method_field('delete') }}
                                    <button class="btn btn-xs btn-danger" type="submit" title="hapus"><i
                                            class="fa fa-fw fa-trash"></i>Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @endforeach
                        @else
                        <div class="card-body">
                            <h2>No Data</h2>
                        </div>
                        @endif
                    </tbody>
                </table>
            </div>
            <!-- /.box-body -->
            <div class="box-footer clearfix">
                <div class="pull-right">
                {{ $datas->links() }}
                </div>
            </div>
            <!-- /.box-footer-->
        </div>
        <!-- /.box -->
    </section>
    <!-- /.content -->
    <div class="modal fade" id="input-stok">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span></button>
                    <h4 class="modal-title">Tambah Barang</h4>
                </div>
                <form role="form" action="{{ route('stok_pabrik.store') }}" method="post">
                    <div class="modal-body">
                        <!-- form start -->
                        {{ csrf_field() }}
                        <div class="box-body">
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label for="klasifikasi_satu">Klasifikasi 1 </label>
                                        <select name="klasifikasi_satu_id" style="width:100%" class="form-control select2 klasifikasi_satu" id="klasifikasi_satu" data-plugin="selectpicker" data-live-search="true">
                                            <option value="">Pilih Klasifikasi Satu</option>
                                            @foreach ($klasifikasi_satu as $satu)
                                            <option value="{{$satu->id}}">{{$satu->name}}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="form-group">
                                        <label for="klasifikasi_dua">Klasifikasi 2 </label>
                                        <select name="klasifikasi_dua_id" style="width:100%" class="form-control select2 klasifikasi_dua" id="klasifikasi_dua" data-plugin="selectpicker" data-live-search="true">
                                            <option value="">Pilih Klasifikasi Dua</option>    
                                        </select>
                                    </div>
                                    <div class="form-group">
                                        <label for="klasifikasi_dua">Klasifikasi 3 </label>
                                        <select name="klasifikasi_tiga_id" style="width:100%" class="form-control select2 klasifikasi_tiga" id="klasifikasi_tiga" data-plugin="selectpicker" data-live-search="true">
                                            <option value="">Pilih Klasifikasi Tiga</option>    
                                        </select>
                                    </div>
                                    <div class="form-group">
                                        <label for="nama_barang_baru">Nama Barang Baru</label>
                                        <input id="nama_barang_baru" name="nama_barang_baru" type="text" class="form-control form-control-sm" autocomplete="off" placeholder="Nama Barang Baru">
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <div class="row">
                                        <div class="form-group col-md-6">
                                            <label>Satuan</label>
                                            <select name="satuan" style="width:100%" class="form-control select2 satuan" id="satuan">
                                                <option value="">Pilih Satuan</option>
                                                @foreach ($satuan as $sat)
                                                    <option value="{{$sat->id}}">{{$sat->nama_satuan}}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="form-group col-md-6">
                                            <label>Masa Pakai</label>
                                            <select name="masa_pakai" class="form-control masa_pakai" id="masa_pakai">
                                                <option value="">Pilih Masa Pakai</option>
                                                @foreach ($item_periods as $period)
                                                    <option value="{{$period->id}}">{{$period->duration}} @if($period->notes != null) ({{$period->notes}}) @endif</option>
                                                @endforeach
                                            </select>
                                        </div>  
                                    </div>     
                                    <div class="row">                            
                                        <div class="form-group col-md-6">
                                            <label for="qty_barang">Qty Barang</label>
                                            <input id="qty_barang" name="qty_barang" type="text" class="form-control form-control-sm" autocomplete="off" placeholder="Qty Barang">
                                        </div>
                                        <div class="form-group col-md-6">
                                            <label for="qty_minimum">Qty Minimum</label>
                                            <input id="qty_minimum" name="qty_minimum" type="text" class="form-control form-control-sm" autocomplete="off" placeholder="Qty Minimum">
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label>Keterangan Tambahan</label>
                                        <input id="keterangan_barang" name="keterangan_barang" type="text" class="form-control form-control-sm" autocomplete="off" placeholder="Keterangan Tambahan">
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- /.box-body -->
                    </div>
                    <div class="modal-footer">
                        <button type="reset" class="btn btn-default">Reset</button>
                        <button type="submit" class="btn btn-primary">Simpan</button>
                    </div>
                </form>
            </div>
            <!-- /.modal-content -->
        </div>
        <!-- /.modal-dialog -->
    </div>
    <!-- /.modal -->
    @foreach($datas as $data)
    <!-- /.content -->
    <div class="modal fade" id="edit-obt_{{$data->id}}">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span></button>
                    <h4 class="modal-title">Edit data</h4>
                </div>
                <form role="form" action="{{ route('stok_pabrik.update', $data->id) }}" method="post">
                    <div class="modal-body">
                        <!-- form start -->
                        {{ csrf_field() }}
                        {{ method_field('put') }}
                        <div class="box-body">
                            <div class="row">
                                <div class="col-md-12">
                                    <input id="klasifikasi_lama" name="klasifikasi_lama" type="hidden" class="form-control form-control-sm" autocomplete="off" value="{{$data->kode_item}}">
                                    <div class="form-group">
                                        <label for="nama_barang_baru">Nama Barang</label>
                                        <input id="nama_barang_baru" name="nama_barang_baru" type="text" class="form-control form-control-sm" autocomplete="off" placeholder="Nama Barang Baru" value="{{$data->nama_barang}}">
                                    </div>
                                    <div class="form-group">
                                        <label>Keterangan Tambahan</label>
                                        <input id="keterangan_barang" name="keterangan_barang" type="text" class="form-control form-control-sm" autocomplete="off" placeholder="Keterangan Tambahan" value="{{$data->keterangan_barang}}">
                                    </div>
                                    <div class="form-group">
                                        <label>Satuan</label>
                                        <select name="satuan" style="width:100%" class="form-control select2 satuan" id="satuan">
                                            <option value="">Pilih Satuan</option>
                                            @foreach ($satuan as $sat)
                                                <option value="{{$sat->id}}" @if($sat->id == $data->satuan) selected @endif>{{$sat->nama_satuan}}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="form-group">
                                        <label>Masa Pakai</label>
                                        <select name="masa_pakai" class="form-control masa_pakai" id="masa_pakai">
                                            <option value="">Pilih Masa Pakai</option>
                                            @foreach ($item_periods as $period)
                                                <option value="{{$period->id}}" @if($period->id == $data->masa_pakai) selected @endif>{{$period->duration}} @if($period->notes != null) ({{$period->notes}}) @endif</option>
                                            @endforeach
                                        </select>
                                    </div>                                    
                                    <div class="form-group">
                                        <label for="qty_barang">Qty Barang</label>
                                        <input id="qty_barang" name="qty_barang" type="text" class="form-control form-control-sm" autocomplete="off" placeholder="Qty Barang" value="{{$data->qty_barang}}">
                                    </div>
                                    <div class="form-group">
                                        <label for="qty_minimum">Qty Minimum</label>
                                        <input id="qty_minimum" name="qty_minimum" type="text" class="form-control form-control-sm" autocomplete="off" placeholder="Qty Minimum" value="{{$data->qty_minimum}}">
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- /.box-body -->
                    </div>
                    <div class="modal-footer">
                        <button type="reset" class="btn btn-default">Reset</button>
                        <button type="submit" class="btn btn-primary">Simpan</button>
                    </div>
                </form>
            </div>
            <!-- /.modal-content -->
        </div>
        <!-- /.modal-dialog -->
    </div>
    <!-- /.modal -->
    @endforeach
</div>
<!-- /.content-wrapper -->
@endsection
@section('js')
<script>
$('.select2').select2();
$('.select_2').select2();
$(document).on('change', '.klasifikasi_satu', function () {
    const klasifikasiSatu = $(this).val();
    const klasifikasiDua = $('select.klasifikasi_dua'); // pastikan ini <select>
                
    if (!klasifikasiSatu) {
        klasifikasiDua.empty()
            .append('<option value="">Pilih Klasifikasi Dua</option>');
        return;
    }

    klasifikasiDua.empty()
        .append('<option value="">Loading...</option>');

    $.ajax({
        url: '<?= route("klasifikasi.get.sub") ?>?id=' + klasifikasiSatu,
        type: 'GET',
        dataType: 'json',
        success: function (data) {
            klasifikasiDua.empty()
                .append('<option value="">Pilih Klasifikasi Dua</option>');

            if (data && data.data && data.data.length > 0) {
                $.each(data.data, function (key, value) {
                    klasifikasiDua.append(`<option value="${value.id}">${value.name}</option>`);
                });
            } else {
                klasifikasiDua.append('<option value="">Tidak ada data tersedia</option>');
            }
        },
        error: function () {
            klasifikasiDua.empty()
                .append('<option value="">Error memuat data</option>');
        }
    });
});
$(document).on('change', '.klasifikasi_dua', function() {
    let klasifikasiDua = $(this).val();
    let klasifikasiTiga = $("select.klasifikasi_tiga");
        
    if (!klasifikasiDua) {
        klasifikasiTiga.empty().append('<option value="">Pilih Klasifikasi Dua</option>');
        return;
    }
        
    klasifikasiTiga.empty()
        .append('<option value="">Loading...</option>');
            
    $.ajax({
        url: '<?= route("klasifikasi.get.sub.items") ?>?id=' + klasifikasiDua,
        type: 'GET',
        dataType: 'json',
        success: function(data) {
            klasifikasiTiga.empty();
            klasifikasiTiga.html('<option value="">Pilih Klasifikasi Tiga</option>');
            if (data && data.data && data.data.length > 0) {
                $.each(data.data, function(key, value) {
                    klasifikasiTiga.append(
                        '<option value="' + value.id + '">' + value.name + '</option>'
                    );
                });
            } else {
                klasifikasiTiga.html('<option value="">Pilih Klasifikasi Tiga</option><option value="">Tidak ada data tersedia</option>');
            }
        },
        error: function(xhr, status, error) {
            klasifikasiTiga.empty()
                .append('<option value="">Error memuat data</option>');
        }
    });
});

    window.onload = function(){
        $("#data_lama").change(function () {
            var ambilNamaLama = $("#data_barang_lama-"+this.value).data('nama_barang_lama');
            var ambilQtyBarang = $("#data_barang_lama-"+this.value).data('stok');
            var ambilQtyMinimum = $("#data_barang_lama-"+this.value).data('stok_minimum');
            $("#nama_barang_baru").val(ambilNamaLama);
            $("#qty_barang").val(ambilQtyBarang);
            $("#qty_minimum").val(ambilQtyMinimum);
        });
    }
</script>
@stop