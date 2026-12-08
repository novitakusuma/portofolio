<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Document</title>
<style type="text/css">
header h3
{
    padding-top:-5%;
    position:absolute;
    width:150px;
}

main 
{
    position:absolute;
    padding-top:-3%;
    size: 21cm 14cm;
    font-family: "Monaco", monospace;
    font-weight: bold;
}

table {
    font-size: 10pt;
    border-collapse: collapse;
    padding-top:10px;

}

tfoot tr td {
    font-size: 10pt;
    padding: 6px;
}

.gray {
    background-color: lightgray
}

.left {
    border-left: 0.5px solid grey;
}

.top {
    border-top: 0.5px solid grey;
}

.right {
    border-right: 0.5px solid grey;
    padding: 6px;
}

.bottom {
    border-bottom: 0.5px solid grey;
}
.isi{
    font-size: 9pt;
}
</style>
</head>
<header>
        <h3>FAGETTI</h3>
</header>
<body>
<main>
    <table width="100%">
        <tr>
            <td colspan="3" style="text-align:right">Cibitung, {!!tglIndo($data['tgl_permintaan'])!!}</td>
        </tr>
        <tr>
            <td style="width:25%"><i>Nomor</i></td>
            <td style="width:1%"><i>:</i></td>
            <td><i>{{$data['no_pengambilan']}}</i></td>
        </tr>
        <tr>
            <td style="width:25%"><i>Nama Penerima</i></td>
            <td style="width:1%"><i>:</i></td>
            <td><i>{{$data['get_ppic']['nama']}}</i></td>
        </tr>
        <tr>
            <td style="width:25%"><i>Kode Line/Departemen</i></td>
            <td style="width:1%"><i>:</i></td>
            <td><i>{{$data['get_kode_line']['code']}}</i></td>
        </tr>
    </table> 
    <table width="100%">
        <thead>
            <tr>
                <th class="top left right bottom">Nama Barang</th>
                <th class="top right bottom">Kode Barang</th>
                <th class="top right bottom">Jumlah (Qty)</th>
                <th class="top right bottom">Unit (Satuan)</th>
            </tr>
        </thead>
        <tbody class="isi">
            @foreach($data['get_list'] as $list)
            <tr>
                <td class="left right">{!! $list['get_brg']['get_nama_barang']['name'] !!}</td>
                <td class="right" align="center">{!! $list['get_brg']['get_nama_barang']['get_klasifikasi2']['get_klasifikasi1']['code'] !!}{!! $list['get_brg']['get_nama_barang']['get_klasifikasi2']['code'] !!}{!! $list['get_brg']['get_nama_barang']['code'] !!}</td>
                <td class="right" align="center">{!! $list['qty_pengambilan'] !!}</td>
                <td class="right" align="center">{!! $list['get_brg']['get_sat']['nama_satuan'] !!}</td>
            </tr>
            @endforeach
            <tr>
                <td class="top" colspan="4"></td>
            </tr>
        </tbody>
    </table>
    <table width="100%">
        <tr>
            <td><strong>NOTE :</strong></td>
        </tr>
        <tr>
            <td>- @if($data->keterangan != ''){{$data->keterangan}}@endif</td>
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
    <table width="100%">
        <tr>
            <th align="center">Penerima,</th>
            <th align="center">Adm Gudang,</th>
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
            <td align="center">(_________________)</td>
            <td align="center">(_________________)</td>
        </tr>
    </table>
</main>
</body>
</html>