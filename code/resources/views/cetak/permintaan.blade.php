<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Document</title>
<style type="text/css">
header img
{
    position:absolute;
    text-align:center;
    width:150px;
}

main 
{
    position:absolute;
    padding-top:9%;
    size: 21cm 29.7cm;
}

{
    font-family: Verdana, Arial, sans-serif;
}

table {
    font-size: 10pt;
    border-collapse: collapse;
    padding-top:10px;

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
</head>
<header>
        <img src="{{asset('images/logo_fgt.png')}}" alt="" width="150" />
</header>
<body>
<main>
    <table width="100%">
        <tr>
            <td colspan="3" class="top" style="text-align:right">Jakarta, {!!tglIndo($data['tgl_permintaan'])!!}</td>
        </tr>
        <tr>
            <td style="width:10%">Nomor</td>
            <td style="width:1%">:</td>
            <td>{{$data['no_permintaan']}}</td>
        </tr>
        <tr>
            <td style="width:10%">Lampiran</td>
            <td style="width:1%">:</td>
            <td> - </td>
        </tr>
        <tr>
            <td style="width:10%">Hal</td>
            <td style="width:1%">:</td>
            <td>Permintaan Barang</td>
        </tr>
    </table>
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
    <table width="100%">
        <tr>
            <td>Dengan hormat ,</td>
        </tr>
        <tr>
            <td>Bersama ini kami bermaksud mengajukan permintaan barang untuk {{ $data['departemen'] }} dengan rincian sebagai berikut :</td>
        </tr>
    </table>
    <table width="100%">
        <thead style="background-color: lightgray;">
            <tr>
                <th class="top left right bottom">Nama Barang</th>
                <th class="top right bottom" align="center">Kode Barang</th>
                <th class="top right bottom" align="center">Spesifikasi</th>
                <th class="top right bottom" align="center">Foto Barang</th>
                <th class="top right bottom" align="center">Jumlah(QTY) / Unit(satuan)</th>
            </tr>
        </thead>
        <tbody>
            @foreach($data['get_list'] as $list)
            <tr>
                <td class="left right">{!! get_brg($list['id_barang'])['nama_barang'] !!}</td>
                <td class="right">{!! $list['nm_item'] !!}</td>
                <td class="right">{!! $list['spesifikasi'] !!}</td>
                <td class="right">
                    @if($list['gambar']!=null)
                    <img src ="{{ url(''.$list['gambar']) }}" width="50px" align="center">
                    @endif
                </td>
                <td class="right" align="center">{!! $list['qty_permintaan']." ".$list['sat_item'] !!}</td>
            </tr>
            @endforeach
            <tr>
                <td class="top" colspan="5"></td>
            </tr>
        </tbody>
    </table>
    <table width="100%">
        <tr>
            <td><strong>NOTE :</strong></td>
        </tr>
        <tr>
            <td>@if($data->keterangan != '')- {{$data->keterangan}}@endif</td>
        </tr>
        <tr><td>- Mohon permintaan ini segera di tanggapi setelah berkas ini diterima.</td></tr>
        <tr><td>- Permintaan diatas hanya berlaku 2 minggu dari tanggal permintaan.</td></tr>
        <tfoot>
        <tr><td>Demikian permintaan barang dari kami, atas perhatian & kerjasamanya kami ucapkan terima kasih.</td></tr></tfoot>
    </table>
    <table width="100%">
        <tr>
            <th align="center">Dibuat oleh,</th>
            <th align="center">Mengetahui,</th>
        </tr>
        <tr><td><br></td><td><br></td></tr>
        <tr><td><br></td><td><br></td></tr>
        <tr><td><br></td><td><br></td></tr>
        <tr>
            <td align="center">( <u>{!! Auth::user()->name !!}</u> )</td>
            <td align="center">(_________________)</td>
        </tr>
    </table>
</main>
</body>
</html>