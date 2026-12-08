<!DOCTYPE html>
<html>
<head>
    <title>Cetak Barcode - {{ $barang->kode_item }}</title>
    <style>
        /* Pengaturan agar setiap barcode berada di halaman baru atau rapi saat diprint */
        .barcode-card {
            text-align: center;
            padding: 15px;
            margin-bottom: 20px;
            border: 1px dashed #ccc; /* Garis bantu potong */
            display: inline-block;
            width: 250px;
        }
        .barcode-img svg {
            width: 200px;
            height: 60px;
        }
        @media print {
            .barcode-card {
                page-break-inside: avoid; /* Mencegah barcode terpotong antar halaman */
            }
            button { display: none; } /* Sembunyikan tombol print saat mencetak */
        }
    </style>
</head>
<body>
    <div style="margin-bottom: 20px;">
        <button onclick="window.print()">Klik untuk Cetak (Total: {{ $barang->qty_barang }} Label)</button>
    </div>
    @php
        $generator = new \Picqer\Barcode\BarcodeGeneratorSVG();
        $qty = $barang->qty_barang > 0 ? $barang->qty_barang : 1;
    @endphp
    @for ($i = 0; $i < $qty; $i++)
        <div class="barcode-card">
            <small>{{ $barang->item_description }}</small>
            <div class="barcode-img">
                {!! $generator->getBarcode($barang->kode_item, $generator::TYPE_CODE_128) !!}
            </div>
            <div style="font-size: 12px; font-weight: bold; margin-top: 5px;">
                {{ $barang->kode_item }}
            </div>
        </div>
    @endfor
</body>
</html>