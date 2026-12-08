@extends('layouts.master')

@section('content')
{{Session::has('message')}}
<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
        <h1>
            Data Permintaan Barang
        </h1>
    </section>

    <!-- Main content -->
    <section class="content">
        @php $key = isset($_GET['q'])?$_GET['q'] : null @endphp
        <!-- Default box -->
        <div class="box">
            <div class="box-header with-border">
                <h3 class="box-title">Tabel Data Permintaan</h3>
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
                <form action="{{ url('/cari_inbound') }}" method="get">
                    <div class="input-group input-group-sm">
                        <input type="text" class="form-control" name="q" value="{{$key}}" autocomplete="off">
                        <span class="input-group-btn">
                            <button type="submit" class="btn btn-info btn-flat">Go</button>
                        </span>
                    </div>
                </form>
            </div>
            <div class="box-body table-responsive">
                <table class="table table-bordered">
                    <tbody>
                        @if($datas->count()>0)
                        <tr>
                            <th style="width:5%">#</th>
                            <th>NAMA BARANG</th>
                            <th>NO PERMINTAAN</th>
                            <!-- <th>DIMINTA</th>
                            <th>DEPARTEMEN</th> -->
                            <th>QTY PERMINTAAN</th>
                            <th>QTY DITERIMA</th>
                            <th>TGL DITERIMA</th>
                            <th style="width:15%">Action</th>
                        </tr>
                        @foreach($datas as $i => $data)
                        <tr>
                            <td>{{ $datas->firstItem() + $i }}</td>
                            <td>{{ nm_brg($data->id_barang) }}</td>
                            <td>{{ $data->no_permintaan }}</td>
                            <!-- <td>{{ $data->diminta_oleh }}</td>
                            <td>{{ $data->departemen }}</td> -->
                            <td>{{ $data->qty_permintaan }}</td>
                            <td>{{ $data->qty_terima }}</td>
                            <td>{{ tgl_in_out($data->id_barang, $data->no_permintaan) }}</td>
                            <td>@if($data->acc && !$data->closed && $data->qty_permintaan > $data->qty_terima)
                            <button class="btn btn-xs bg-blue" data-toggle="modal" data-target="#inbound_{{$data->id}}"><i class="fa fa-fw fa-pencil"></i>inbound</button> <a class="btn btn-xs btn-danger" onclick="if(!confirm('yakin item ini ditolak ?')) { return false }" href="{{ route('tolak_list', $data->id)}}"><i class="fa fa-fw fa-close"></i>ditolak</a> <a class="btn btn-xs bg-green" onclick="if(!confirm('yakin item ini closed ? \n seletah diclosed permintaan selesai')) { return false }" href="{{ route('closed_list', $data->id)}}"><i class="fa fa-fw fa-close"></i> closing</a>@elseif(!$data->acc) <span class="btn btn-xs bg-purple"> ditolak </span>@else <label for="selsai"> selesai</label> @endif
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
            <!-- /.box-body -->
            <div class="box-footer clearfix">
                <ul class="pagination pagination-sm no-margin pull-right">
                    <?php if (1 < $datas->currentpage()){ ?>
                    <li><a href="{{ $datas->previousPageUrl() }}">«</a></li>
                    <?php } ?>
                    <li><a href="#">{{ $datas->currentpage() }}</a></li>
                    <?php if ($datas->currentpage() < $datas->lastPage()){ ?>
                    <li><a href="{{ $datas->nextPageUrl() }}">»</a></li>
                    <?php } ?>
                </ul>
            </div>
            <!-- /.box-footer-->
        </div>
        <!-- /.box -->

    </section>
    <!-- /.content -->
    
    @foreach($datas as $dt_inbound)
    <!-- /.content -->
    <div class="modal fade" id="inbound_{{$dt_inbound->id}}">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span></button>
                    <h4 class="modal-title">FORM PENGISIAN BARANG DITERIMA</h4>
                </div>
                <form role="form" action="{{ route('inbound_post', $dt_inbound->id) }}" method="post">
                    <div class="modal-body">
                        <!-- form start -->
                        {{ csrf_field() }}
                        {{ method_field('put') }}
                        <div class="box-body">
                            <div class="row">
                                <div class="col-md-12">
                                <input type="hidden" name="id_brg" value="{{ $dt_inbound->id_barang }}">
                                <input type="hidden" name="no_ref" value="{{ $dt_inbound->no_permintaan }}">
                                    <div class="form-group">
                                        <label for="status_barang">STATUS BARANG</label>
                                        <select name="status_barang" class="form-control" id="status_barang" required>
                                            <option value="">Pilih Status</option>
                                            <option value="1">Sesuai</option>
                                            <option value="2">Tidak Sesuai</option>
                                        </select>
                                    </div>                                    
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
                        <!-- /.box-body -->
                    </div>
                    <div class="modal-footer">
                        <button type="submit" class="btn btn-primary" onclick="if (!confirm('data ini akan di tambah ke stok barang \nanda yakin akan inbound ?')) { return false }">Simpan</button>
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
@stop