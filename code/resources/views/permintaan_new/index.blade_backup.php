@extends('layouts.master')
@section('css')
<style>
.permintaan{
  width: 1400px;
}
</style>
@stop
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
                <form action="{{ url('cari_permintaan') }}" method="get">
                    <div class="input-group input-group-sm col-md-12">
                        <div class="input-group-btn">
                            <select name="cari" class="btn btn-warning">
                                <option value="diminta_oleh" class="btn btn-default" @if (request()->get('cari') == 'diminta_oleh')selected @endif > Nama Pemesan</option>
                                <option value="divisi" class="btn btn-default" @if (request()->get('cari') == 'divisi')selected @endif > Divisi </option>
                                <option value="jenis_kat" class="btn btn-default" @if (request()->get('cari') == 'jenis_kat')selected @endif > Kategori </option>
                                <option value="nama_barang" class="btn btn-default" @if (request()->get('cari') == 'nama_barang')selected @endif > Nama Barang </option>
                                <option value="dibuat_oleh" class="btn btn-default" @if (request()->get('cari') == 'dibuat_oleh')selected @endif > Dibuat Oleh </option>
                                <option value="status" class="btn btn-default" @if (request()->get('cari') == 'status')selected @endif > Status </option>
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
                <!-- <button type="button" class="btn btn-sm btn-primary pull-right" data-toggle="modal" data-target="#input-permintaan">
                    Buat Permintaan Barang
                </button> -->
                <button class="btn btn-info m-l-1 btn-sm" title="donwload" type="button" data-toggle="modal" data-target="#download"><i class="fa fa-file"> Download Data Permintaan </i></button>
                <br>
                <br>
                <table class="table table-bordered">
                    <tbody>
                        @if($datas->count()>0)
                        <tr>
                            <th style="width: 1%">#</th>
                            <th style="width: 10%">NO PERMINTAAN</th>
                            <th style="width: 10%">LOKASI</th>
                            <th>TGL PERMINTAAN</th>
                            <th>DIMINTA</th>
                            <th>DEPARTEMEN</th>
                            <th>DIBUAT</th>
                            <th>STATUS</th>
                            <th>LIST BARANG</th>
                            <th>Action</th>
                        </tr>
                        @foreach($datas as $i => $data)
                        <tr>
                            <td>{{ $datas->firstItem() + $i }}</td>
                            <td>{{ $data->no_permintaan }}</td>
                            <td>@if($data->lok_area == 'P'){{ 'AREA PABRIK' }}@elseif($data->lok_area == 'G'){{ 'AREA GUDANG' }}@else {{ '-' }} @endif</td>
                            <td>{{ \Carbon\Carbon::parse($data->tgl_permintaan)->format('d F Y')}}</td>
                            <td>{{ $data->diminta_oleh }}</td>
                            <td>{{ $data->departemen }}</td>
                            <td width="7%">{{ $data->dibuat_oleh }}@if($data->jenis_kat == 1) <i>(import&local)</i> & Lokal @elseif($data->jenis_kat == 2)<i> (import) </i> @else <i>(lokal)</i> @endif</td>
                            <td width="7%">{{$data->progres_po}} @if($data->progres_po != "belum diproses") <i>({{ \Carbon\Carbon::parse($data->updated_at)->format('d/m/y')}}) @endif</i></td>
                            <td width="15%">{!! call_brg_perm($data->id) !!}</td>
                            <td><form id="del-{{$data->id}}" action="{{ route('permintaan.destroy', $data->id) }}" method="post">
                                    {{ csrf_field() }}
                                    {{ method_field('delete') }}
                                    <div class="btn-group">
                                    <button type="button" class="btn btn-sm btn-info">Action</button>
                                    <button type="button" class="btn btn-sm btn-info dropdown-toggle" data-toggle="dropdown" aria-expanded="false">
                                    <span class="caret"></span>
                                    <span class="sr-only">Toggle Dropdown</span>
                                    </button>
                                    <ul class="dropdown-menu" role="menu">
                                    <li><a target="_blank" href="{!! route('permintaan.show', $data->id) !!}" title="show data"><i class="fa fa-fw fa-eye"></i> lihat</a></li>
                                    @if($data->progres_po == "belum diproses")
                                    <li><a href="{!! route('permintaan.edit',$data->id) !!}" title="edit data"><i class="fa fa-fw fa-pencil"></i> edit</a></li>
                                    <li><a data-id="{{$data->id}}" class="submit" title="hapus"><i class="fa fa-fw fa-trash"></i> hapus</a></li>@endif
                                    <li><a href="{{ route('cetak_permintaan',$data['id']) }}" type="button" onclick="if(!confirm('Permintaan akan di kunci dan tidak dapat di edit \nCek kembali detail permintaan sebelum di cetak.. \nTetap Download Permintaan (PDF) ?')) { return false } else{ }"><i class="fa-xs ion-archive"> Download (.pdf)</i></a></li>
                                    </ul>
                                    </div>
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
    <div class="modal fade" id="input-permintaan">
        <div class="modal-dialog permintaan">
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span></button>
                    <h4 class="modal-title">FORM PERMINTAAN</h4>
                </div>
                <form role="form" action="{{ route('permintaan.store') }}" method="post" enctype="multipart/form-data">
                    <div class="modal-body">
                        <!-- form start -->
                        {{ csrf_field() }}
                        <div class="box-body">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="username">DIBUAT OLEH</label>
                                        <input type="text" class="form-control" name="dibuat_oleh" value="{!! Auth::user()->name !!}" readonly>
                                    </div>
                                    <div class="row">
                                        <div class="form-group col-md-6">
                                            <label>TANGGAL PERMINTAAN</label>
                                            <span class="text-red" style="font-size:8pt"> *harus di isi</span>
                                            <div class="input-group date">
                                                <div class="input-group-addon">
                                                    <i class="fa fa-calendar"></i>
                                                </div>
                                                <input autocomplete="off" type="text" data-date-format="dd/mm/yyyy" class="form-control pull-right datepicker" placeholder="dd/mm/yyyy" name="tgl_permintaan" required value="{!! Carbon\Carbon::parse(date('Y-m-d'))->format('d/m/Y') !!}">
                                            </div>
                                        </div>
                                        <div class="form-group col-md-6">
                                            <label for="urgensi">URGENSI PERMINTAAN</label>
                                            <select name="urgensi" class="form-control" id="urgensi">
                                                <option value="1">Tidak Urgent</option>
                                                <option value="2">Urgent</option>
                                                <option value="3">Sangat Urgent</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label for="username">File Attachment</label>
                                        <input type="file" class="form-control" name="file_upload">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="name">JENIS PERMINTAAN</label>
                                        <span class="text-red" style="font-size:8pt"> *harus di isi</span>
                                        <select name="jenis_kat" class="form-control" id="jenis_kat" required>
                                            <option value="0">LOKAL</option>
                                            <option value="2">IMPORT</option>
                                            <option value="1">IMPORT & LOKAL</option>
                                        </select>
                                    </div>
                                    <div class="form-group">
                                        <label for="name">DIMINTA OLEH</label>
                                        <span class="text-red" style="font-size:8pt"> *harus di isi</span>
                                        <input required autocomplete="off" type="text" class="form-control" placeholder="isi diminta oleh" name="diminta_oleh">
                                    </div>
                                    <div class="form-group">
                                        <label for="name">DEPARTEMEN YANG MINTA</label>
                                        <span class="text-red" style="font-size:8pt"> *harus di isi</span>
                                        <input required autocomplete="off" type="text" class="form-control" placeholder="isi departemen yang minta" name="departemen">
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label for="keterangan">KETERANGAN</label>
                                        <textarea colspan="3" class="form-control" name="keterangan" placeholder="Keterangan"></textarea>
                                    </div>
                                </div>
                                <hr>
                                <div class="col-md-12">
                                    <div class="table-responsive">
                                        <table class="table table-striped" id="tb_item">
                                            <thead>
                                                <tr>
                                                    <th style="width:35%">NAMA BARANG</th>
                                                    <th style="width:25%">SPESIFIKASI</th>
                                                    <th style="width:13%">QTY</th>
                                                    <th style="width:12%">SATUAN</th>
                                                    <th style="width:25%">GAMBAR</th>
                                                    <th>Action</th>
                                                </tr>
                                            </thead>
                                            <tbody id='dynamic_field'>
                                                <tr >
                                                    <td>
                                                        <select name="id_barang[]" id="id_barang" class="form-control id_nm select2" style="width:100%" required>
                                                            <option value="" disabled selected>Pilih Barang</option>
                                                            @foreach ($brg as $barang)
                                                            <option id="barang-{{$barang->id}}" value="{{ $barang->id }}" data-nama_barang="{{$barang->nama_barang}}" data-satuan="{{$barang['get_sat']['nama_satuan']}}">{{ $barang->nama_barang}}</option>
                                                            @endforeach
                                                        </select>
                                                    </td>
                                                    <td><textarea colspan="3" class="form-control" name="spesifikasi[]" placeholder="spesifikasi"></textarea></td>
                                                    <td><input type="number" class="form-control" name="qty[]" autocomplete="off" min="1" required></td>
                                                    <td><input type="text" class="form-control" name="satuan[]" id="satuan" readonly></td>
                                                    <td><input type="file" class="form-control" name="gambar[]" id="gambar"></td>
                                                    <td><button type="button" name="addnew" id="addnew" class="btn btn-xs btn-success">Tambah List</button></td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- /.box-body -->
                    </div>
                    <div class="modal-footer">
                        <button type="submit" class="btn btn-primary" onclick="if (!confirm('buat permintaan baru ?')) { return false }">Simpan</button>
                    </div>
                </form>
            </div>
            <!-- /.modal-content -->
        </div>
        <!-- /.modal-dialog -->
    </div>
    <!-- /.modal -->
    <div class="modal fade" id="download">
        <div class="modal-dialog download">
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span></button>
                    <h4 class="modal-title">Download Permintaan</h4>
                </div>
                <form class="js-validate-1" method="post" action="{{ route('download_permintaan') }}">
                    {{ csrf_field() }}
                    <div class="modal-body">
                        <div class="col-md-12">
                            <div class="form-group">
                                <h4 class="demo-sub-title">Date Range</h4>
                                <div class="datepicker-wrapper open">
                                    <div class="input-daterange input-group" data-plugin="datepicker">
                                        <input class="form-control" type="date" name="start" autocomplete="off"><span class="input-group-addon">to</span>
                                        <input class="form-control" type="date" name="end" autocomplete="off">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button class="btn btn-primary" type="submit">Simpan</button>
                    </div>
                </form>
            </div>
            <!-- /.modal-content -->
        </div>
        <!-- /.modal-dialog -->
    </div>
</div>
<!-- /.content-wrapper -->
@endsection
@section('js')
<script>
$('.select2').select2();
    window.onload = function(){
        $("#id_barang").change(function () {
            var ambilSatuan = $("#barang-"+this.value).data('satuan');
            $("#satuan").val(ambilSatuan);
        });
    }
    $(document).ready(function() {
        var i = 0;
        $('#addnew').click(function() {
            i++;
            var json = <?php echo $brg ?>;
            $('#dynamic_field').append('<tr id="row'+i+'"><td><select name="id_barang['+i+']" id="id_barang'+i+'" class="form-control celect2" style="width:100%"><option value="" disabled selected>Pilih Barang</option></select></td><td><textarea colspan="3" class="form-control" name="spesifikasi[]" placeholder="spesifikasi"></textarea></td><td><input type="number" class="form-control" name="qty[]" autocomplete="off"></td><td><input type="text" class="form-control" name="satuan['+i+']" id="satuan'+i+'" readonly></td><td><input type="file" class="form-control" name="gambar['+i+']" id="gambar'+i+'"></td><td><button type="button" name="remove" id="'+i+'" class="btn btn-xs btn-danger btn_remove">Hapus List</button></td></tr>');
            $(".celect2").select2();
            var select = $(".celect2").attr("name", "id_barang[]");
            $.each(json,function(index,json){
                select.append($("<option></option>").attr("value", json.id).text(json.nama_barang));
                $('#id_barang'+index).on('change', function (e) {
                    var ambilsat = $("#barang-"+this.value).data("satuan");
                    // console.log(ambilsat);
                    $("#satuan"+index).val(ambilsat);
                });
            });
        });
        $(document).on('click', '.btn_remove', function() {
            var button_id = $(this).attr("id");
            i--;
            $('#row' + button_id + '').remove();
        });
        // button submit //
        $('.submit').click(function() {
            if (!confirm('Hapus Permintaan ini ?')) {
                return false;
            }else{
                var form = $('#del-'+$(this).attr('data-id'));
                form.submit();
            }
        });
        // $('textarea[name="spesifikasi"]').ckeditor();
    });
</script>
@stop