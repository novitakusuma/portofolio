@extends('layouts.master')

@section('content')
{{Session::has('message')}}
<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
        <h1>
            Data Stok Barang Pabrik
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
                <h3 class="box-title">Tabel Data Stok Barang Pabrik</h3>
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
                <form action="{{ url('/cari_barang_pabrik') }}" method="get">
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
                                <option value="kode_item" class="btn btn-default" @if (request()->get('cari') ==
                                    'kode_item')selected @endif > Kode Item </option>
                                <option value="nama_pabrik" class="btn btn-default" @if (request()->get('cari') ==
                                    'nama_pabrik')selected @endif > Nama Barang </option>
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
                    <i class="fa fa-fw fa-print"></i>Download Data Stok Barang Pabrik
                </a>
                <!-- <button type="button" class="btn btn-success" data-toggle="modal" data-target="#import-peg">
                    Import Excel
                </button> -->
                <table class="table table-bordered">
                    <tbody>
                        @if($datas->count()>0)
                        <tr>
                            <th style="width: 1%">#</th>
                            <th style="width: 10%">Kode Item</th>
                            <th style="width: 20%">Nama Barang</th>
                            <th style="width: 20%">Nama Lain * </th>
                            <th style="width: 5%">Quantity</th>
                            <th style="width: 5%">Quantity Minimum</th>
                            <th style="width: 10%">Jenis</th>
                            <th style="width: 10%">Action</th>
                        </tr>
                        @foreach($datas as $i => $data)
                        <tr>
                            <td>{{ $datas->firstItem() + $i }}</td>
                            <td>{{ $data->kode_item }}</td>
                            <td>{{ $data->nama_pabrik }}</td>
                            <td>{{ $data->nama_barang }}</td>
                            @if($data->qty_barang <= $data->qty_minimum) 
                                <td style="background-color:#FF0000"> {{ $data->qty_barang.' / '.$data->get_sat->nama_satuan }}</td>
                            @else
                                <td style="background-color:#00FF00"> {{ $data->qty_barang.' / '.$data->get_sat->nama_satuan }}</td>
                            @endif
                            <td>{{ $data->qty_minimum.' / '.$data->get_sat->nama_satuan }}</td>
                            <td>{{ $data->jenis_barang }}</td>
                            <td>
                                <form width="200px" action="{{ route('barang.destroy', $data->id) }}" method="post">
                                    <button type="button" class="btn btn-xs btn-warning" data-toggle="modal"
                                        data-target="#edit-obt_{{$data->id}}" title="edit data"><i
                                            class="fa fa-fw fa-pencil"></i>data</button>
                                    {{ csrf_field() }}
                                    {{ method_field('delete') }}
                                    <button class="btn btn-xs btn-danger" type="submit" title="hapus"><i
                                            class="fa fa-fw fa-trash"></i>hapus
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
                <form role="form" action="{{ route('barang.store') }}" method="post">
                    <div class="modal-body">
                        <!-- form start -->
                        {{ csrf_field() }}
                        <div class="box-body">
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label for="nama_barang">NAMA BARANG</label>
                                        <input type="text" class="form-control" placeholder="isi nama barang"
                                            autocomplete="off" name="nama_barang">
                                    </div>
                                    <div class="form-group">
                                        <label for="code_brg">KODE BARANG</label>
                                        <input type="text" class="form-control" placeholder="isi kode barang"
                                            autocomplete="off" name="kd_barang">
                                    </div>
                                    <div class="form-group">
                                        <label for="jenis_barang">JENIS BARANG</label>
                                        <input type="text" class="form-control" placeholder="isi jenis barang"
                                            autocomplete="off" name="jenis_barang">
                                    </div>
                                    <div class="form-group">
                                        <label for="qty">QUANTITY</label>
                                        <input type="number" class="form-control" placeholder="isi qty" min="0" autocomplete="off" name="qty_barang" value="0">
                                    </div>
                                    <div class="form-group">
                                        <label for="qty">QUANTITY MINIMUM</label>
                                        <input type="number" class="form-control" placeholder="isi qty" min="0" autocomplete="off" name="qty_minimum" value="1">
                                    </div>
                                    <div class="form-group">
                                        <label for="satuan">SATUAN</label>
                                        <select name="satuan" style="width:100%" class="form-control select2">
                                            @foreach($satuan as $sat)
                                            <option value="{!! $sat->id !!}">{!! $sat->nama_satuan !!}</option>
                                            @endforeach
                                        </select>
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
                <form role="form" action="{{ route('barang.update', $data->id) }}" method="post">
                    <div class="modal-body">
                        <!-- form start -->
                        {{ csrf_field() }}
                        {{ method_field('put') }}
                        <div class="box-body">
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label for="nama_barang">NAMA BARANG</label>
                                        <input type="text" class="form-control" value="{{$data->nama_barang}}"
                                            autocomplete="off" name="nama_barang">
                                    </div>
                                    <div class="form-group">
                                        <label for="code_brg">KODE BARANG</label>
                                        <input type="text" class="form-control" value="{{$data->code_stok}}"
                                            autocomplete="off" name="code_brg">
                                    </div>
                                    <div class="form-group">
                                        <label for="jenis_barang">JENIS BARANG</label>
                                        <input type="text" class="form-control" value="{{$data->jenis_barang}}"
                                            autocomplete="off" name="jenis_barang">
                                    </div>
                                    <div class="form-group">
                                        <label for="qty">QUANTITY</label>
                                        <input type="number" class="form-control" value="{{$data->qty_barang}}" autocomplete="off" name="qty_barang">
                                    </div>
                                    <div class="form-group">
                                        <label for="qty">QUANTITY MINIMUM</label>
                                        <input type="number" class="form-control" value="{{$data->qty_minimum}}" autocomplete="off" name="qty_minimum">
                                    </div>
                                    <div class="form-group">
                                        <label for="satuan">SATUAN</label>
                                        <select name="satuan" style="width:100%" class="form-control select2">
                                            @foreach($satuan as $sat)
                                            <option value="{!! $sat->id !!}" @if($sat->id == $data->satuan) selected @endif>{!! $sat->nama_satuan !!}</option>
                                            @endforeach
                                        </select>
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
$(function() {
    //Initialize Select2 Elements
    $('.select2').select2()
});
</script>
@stop