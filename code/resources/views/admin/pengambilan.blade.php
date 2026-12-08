@extends('layouts.master')

@section('content')
{{Session::has('message')}}
<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
        <h1>
            Data Pengambilan Barang
        </h1>
    </section>

    <!-- Main content -->
    <section class="content">
        @php $key = isset($_GET['q'])?$_GET['q'] : null @endphp
        <!-- Default box -->
        <div class="box">
            <div class="box-header with-border">
                <h3 class="box-title">Tabel Data Pengambilan</h3>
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
            <!-- <div class="col-md-12">
                <form action="{{ url('/cari_pengambilan') }}" method="get">
                    <div class="input-group input-group-sm">
                        <input type="text" class="form-control" name="q" value="{{$key}}" autocomplete="off">
                        <span class="input-group-btn">
                            <button type="submit" class="btn btn-info btn-flat">Go</button>
                        </span>
                    </div>
                </form>
            </div> -->
            <div class="box-body table-responsive">
                <table class="table table-bordered">
                    <tbody>
                        @if($datas->count()>0)
                        <tr>
                            <th style="width: 10px">#</th>
                            <th>NO PENGAMBILAN</th>
                            <th>TGL PENGAMBILAN</th>
                            <th>DIMINTA</th>
                            <th>DEPARTEMEN</th>
                            <th>DIBUAT</th>
                            <th>Action</th>
                        </tr>
                        @foreach($datas as $i => $data)
                        <tr>
                            <td>{{ $datas->firstItem() + $i }}</td>
                            <td>{{ $data->no_pengambilan }}</td>
                            <td>{{ \Carbon\Carbon::parse($data->tgl_pengambilan)->format('d F Y')}}</td>
                            <td>{{ $data->diminta_oleh }}</td>
                            <td>{{ $data->departemen }}</td>
                            <td>{{ $data->dibuat_oleh }}</td>
                            <td><a class="btn btn-xs btn-success" data-toggle="modal" data-target="#show-pengambilan_{{$data['id']}}" title="show data"><i class="fa fa-fw fa-eye"></i> lihat</a>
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
    @foreach($datas as $show_data)
    <div class="modal fade" id="show-pengambilan_{{$show_data['id']}}">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span></button>
                    <h4 class="modal-title">DATA PENGAMBILAN</h4>
                </div>
                <div class="modal-body">
                    <div class="box-body">
                        <div class="row">
                            <table width="100%">
                                <tr>
                                    <td valign="top"><img src="{{asset('images/logo_fgt.png')}}" alt="" width="80" /></td>
                                    <td align="right">
                                        <h5>Jakarta, {!!tglIndo($show_data['tgl_pengambilan'])!!}</h5>
                                    </td>
                                </tr>

                            </table>
                            <br>
                            <table width="50%">
                                <tr>
                                    <td>Nomor</td>
                                    <td>:</td>
                                    <td>{{$show_data['no_pengambilan']}}</td>
                                </tr>
                                <tr>
                                    <td>Nama Penerima</td>
                                    <td>:</td>
                                    <td>{{$show_data['diminta_oleh']}}</td>
                                </tr>
                                <tr>
                                    <td>Dept Penerima</td>
                                    <td>:</td>
                                    <td>{{$show_data['departemen']}}</td>
                                </tr>
                                <tr>
                                    <td>Hal</td>
                                    <td>:</td>
                                    <td>Pengambilan Barang</td>
                                </tr>
                            </table>
                            <table width="100%">
                                <thead style="background-color: lightgray;">
                                    <tr>
                                        <th class="top left right bottom">Nama Barang</th>
                                        <th class="top right bottom">Kode Barang(CODE)</th>
                                        <th class="top right bottom">Jumlah(QTY)</th>
                                        <th class="top right bottom">Unit(satuan)</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($show_data['get_list'] as $list)
                                    <tr>
                                        <td class="left right">{!! get_brg($list['id_barang'])['nama_barang'] !!}</td>
                                        <td class="right" align="center">{!! $list['nm_item'] !!}</td>
                                        <td class="right" align="center">{!! $list['qty_pengambilan'] !!}</td>
                                        <td class="right" align="center">{!! $list['sat_item'] !!}</td>
                                    </tr>
                                    @endforeach
                                    <tr>
                                        <td class="top" colspan="9"></td>
                                    </tr>
                                </tbody>
                            </table>
                            <br>
                            <table width="100%">
                                <tr>
                                    <td><strong>NOTE :</strong></td>
                                </tr>
                                <tr>
                                    <td>- @if($show_data->keterangan != ''){{$show_data->keterangan}}@endif</td>
                                </tr>
                                <!--<tr>
                                    <td>- Pengambilan diatas hanya berlaku 2 minggu dari tanggal pengambilan.</td>
                                </tr>-->
                                <tfoot>
                                    <tr>
                                        <td>Berkas pengambilan barang harus di kembalikan 1 lembar ke adm gudang, atas perhatian & kerjasamanya kami ucapkan terima
                                            kasih.</td>
                                    </tr>
                                </tfoot>
                            </table>
                            <br>
                            <table width="100%">
                                <tr>
                                    <th>Penerima,</th>
                                    <th>Adm Gudang,</th>
                                </tr>
                                <tr>
                                    <td><br></td>
                                    <td><br></td>
                                </tr>
                                <tr>
                                    <td><br></td>
                                    <td><br></td>
                                </tr>
                                <tr>
                                    <td><br></td>
                                    <td><br></td>
                                </tr>
                                <tr>
                                    <td>(_________________)</td>
                                    <td>(_________________)</td>
                                </tr>
                            </table>
                        </div>
                    </div>
                    <!-- /.box-body -->
                </div>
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
</script>
@stop