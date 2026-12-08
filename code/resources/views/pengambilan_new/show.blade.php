@extends('layouts.master')
@section('css')
    <style type="text/css">
    @page 
    {
        size: 21cm 29.7cm;
        margin: 20px;
    }

    {
        font-family: Verdana, Arial, sans-serif;
    }

    table {
        font-size: 10pt;
        border-collapse: collapse;

    }

    tfoot tr td {
        font-weight: bold;
        font-size: 10pt;
        padding: 6px;
    }

    .gray {
        background-color: lightgray
    }

    .left {
        border-left: 2px solid black;
    }

    .top {
        border-top: 2px solid black;
    }

    .right {
        border-right: 2px solid black;
        padding: 6px;
    }

    .bottom {
        border-bottom: 2px solid black;
    }
    </style>
@stop
@section('content')
<div class="main-panel">
    <div class="content">
        <div class="page-inner">
			<div class="page-header">
				<h4 class="page-title">Pengambilan Barang</h4>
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
						<a href="#">Pengambilan Barang</a>
					</li>
					<li class="separator">
						<i class="flaticon-right-arrow"></i>
					</li>
					<li class="nav-item">
						<a href="{!! route('pengambilan_new.index') !!}">Tabel Pengambilan Barang</a>
					</li>
				</ul>
			</div>
            <div class="row">
				<div class="col-md-12">
                    <div class="card">
                        <div class="card-header">
                            <div class="d-flex align-items-center">
                                <h4 class="card-title">Data Pengambilan {{$data['no_pengambilan']}}</h4>
                                <a href="{{ route('cetak_pengambilan_new',$data['id']) }}" class="btn btn-primary btn-round ml-auto btn-sm" type="button" onclick="if(!confirm('Pengambilan akan di kunci dan tidak dapat di edit \nCek kembali detail pengambilan sebelum di cetak.. \nTetap Download Pengambilan (PDF) ?')) { return false } else{ }">Cetak</a>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="box-body">
                                <table width="100%">
                                    <tr>
                                        <td valign="top"><img src="{{asset('images/logo_fgt.png')}}" alt="" width="150" /></td>
                                        <td align="right">
                                            <h3>Jakarta, {!!tglIndo($data['tgl_pengambilan'])!!}</h3>
                                        </td>
                                    </tr>
                                </table>
                                <br>
                                <table width="25%">
                                    <tr>
                                        <td>Nomor</td>
                                        <td>:</td>
                                        <td>{{$data['no_pengambilan']}}</td>
                                    </tr>
                                    <tr>
                                        <td>Lampiran</td>
                                        <td>:</td>
                                        <td> - </td>
                                    </tr>
                                    <tr>
                                        <td>Hal</td>
                                        <td>:</td>
                                        <td>Pengambilan Barang</td>
                                    </tr>
                                </table>
                                <br>
                                <table width="100%">
                                    <tr>
                                        <td>Kepada Yang Terhormat ,</td>
                                    </tr>
                                    <tr>
                                        <td><strong>Dept. Purchasing</strong></td>
                                    </tr>
                                    <tr>
                                        <td>Di tempat</td>
                                    </tr>
                                </table>
                                <br>
                                <table width="100%">
                                    <tr>
                                        <td>Dengan hormat ,</td>
                                    </tr>
                                    <tr>
                                        <td>Bersama ini kami bermaksud mengajukan permintaan barang untuk {{ $data['departemen'] }}
                                            dengan rincian sebagai berikut :</td>
                                    </tr>
                                </table>
                                <br/>
                                <table width="100%">
                                    <thead style="background-color: lightgray;">
                                        <tr>
                                            <th class="top left right bottom" width="350px">Nama Barang</th>
                                            <th class="top right bottom" align="center" width="150px">Kode Barang</th>
                                            <th class="top right bottom" align="center" width="150px">Kategori</th>
                                            <th class="top right bottom" align="center" width="100px">Jumlah (Qty)</th>
                                            <th class="top right bottom" align="center" width="100px">Unit (Satuan)</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($data['get_list'] as $list)
                                        <tr>
                                            <td class="left right">{!! $list['get_brg']['get_nama_barang']['name'] !!}</td>
                                            <td class="right" align="center">{!! $list['get_brg']['get_nama_barang']['get_klasifikasi2']['get_klasifikasi1']['code'] !!}{!! $list['get_brg']['get_nama_barang']['get_klasifikasi2']['code'] !!}{!! $list['get_brg']['get_nama_barang']['code'] !!}</td>
                                            <td class="right" align="center">
                                                @if($list['kategori'] == 1)
                                                    Alat kerja / Asset
                                                @else
                                                    Consumable
                                                @endif
                                            </td>
                                            <td class="right" align="center">{!! $list['qty_pengambilan'] !!}</td>
                                            <td class="right" align="center">{!! $list['get_brg']['get_sat']['nama_satuan'] !!}</td>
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
                                        <td>- Mohon pengambilan ini segera di tanggapi setelah berkas ini diterima.</td>
                                    </tr>
                                    <!--<tr>
                                        <td>- Pengambilan diatas hanya berlaku 2 minggu dari tanggal pengambilan.</td>
                                    </tr>-->
                                    <tfoot>
                                        <tr>
                                            <td>Demikian Pengambilan barang dari kami, atas perhatian & kerjasamanya kami ucapkan terima
                                                kasih.</td>
                                        </tr>
                                    </tfoot>
                                </table>
                                <br>
                                <table width="100%">
                                    <tr>
                                        <th>Dibuat oleh,</th>
                                        <th>Mengetahui,</th>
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
                                        <td>( <u>{!! Auth::user()->name !!}</u> )</td>
                                        <td>(_________________)</td>
                                    </tr>
                                </table>
                            </div>
                        </div>
					</div>
				</div>
            </div>
        </div>
    </div>
</div>
@endsection
