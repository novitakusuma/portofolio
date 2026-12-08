@extends('layouts.master')
@section('content')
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
						<a href="{!! route('barang.index') !!}">Tabel Stok Barang</a>
					</li>
                    <li class="separator">
						<i class="flaticon-right-arrow"></i>
					</li>
					<li class="nav-item">
						<a href="#">Form Tambah Barang</a>
					</li>
				</ul>
			</div>
            <div class="row">
				<div class="col-md-12">
                    <div class="card">
                        <div class="card-header">
                            <h4>Form Tambah Barang</h4>
                        </div>
                        <form role="form" action="{{ route('barang.store') }}" method="post">
                            {{ csrf_field() }}
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-sm-12">
                                        <div class="row">
                                            <div class="col-sm-6">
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
                                            <div class="col-sm-6">
                                                <div class="form-group">
                                                    <label for="klasifikasi_dua">Klasifikasi 2:</label>
                                                    <select name="klasifikasi_dua_id" class="form-control klasifikasi_dua select2" id="klasifikasi_dua" required>
                                                    </select>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-sm-12">
                                        <div class="row">
                                            <div class="col-sm-6">
                                                <div class="form-group">
                                                    <label>Nama Item</label>
                                                    <input name="nama_item" type="text" class="form-control" autocomplete="off" placeholder="Nama Item" required>
                                                </div>
                                            </div>
                                            <div class="col-sm-6">
                                                <div class="form-group ">
                                                    <label for="jenis_barang">Jenis Barang</label>
                                                    <select name="jenis_barang" style="width:100%" class="form-control">
                                                        <option value="">Pilih Jenis Barang</option>
                                                        <option value="IMPORT">IMPORT</option>
                                                        <option value="LOKAL">LOKAL</option>
                                                    </select>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-sm-12">
                                        <div class="row">
                                            <div class="col-sm-6">
                                                <div class="form-group ">
                                                    <label for="qty">Qty Barang</label>
                                                    <input name="qty_barang" type="number" class="form-control" min="0" placeholder="Qty Barang" value="0" autocomplete="off" required>
                                                </div>
                                            </div>
                                            <div class="col-sm-6">
                                                <div class="form-group ">
                                                    <label for="qty">Qty Minimum</label>
                                                    <input name="qty_minimum" type="number" class="form-control" min="0" placeholder="Qty Minimum Barang" value="0" autocomplete="off" required>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-sm-12">
                                        <div class="row">
                                            <div class="col-sm-6">
                                                <div class="form-group ">
                                                    <label for="satuan">Satuan Barang</label>
                                                    <select name="satuan" style="width:100%" class="form-control select2" required>
                                                        <option value="">Pilih Satuan</option>
                                                        @foreach($satuan as $sat)
                                                        <option value="{!! $sat->id !!}">{!! $sat->nama_satuan !!}</option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-sm-6">
                                                <div class="form-group ">
                                                    <label for="satuan">Kategori Barang</label>
                                                    <select name="kategori" style="width:100%" class="form-control" required>
                                                        <option value="">Pilih Kategori Barang</option>
                                                        <option value="1">CONSUMABLE</option>
                                                        <option value="2">DURABLE</option>
                                                    </select>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <br> 
                                <hr>
                                <br><br><br>
                                <div class="table-responsive" id="tb_info_pemakaian">
                                    <table id="tb_pemakaian" class="table table-bordered table-head-bg-info">
                                        <thead>
                                            <tr>
                                                <th style="width:35%">Line</th>
                                                <th style="width:15%">Batas Maksimal Penggunaan Per Bulan</th>
                                                <th style="width:10%">Action</th>
                                            </tr>
                                        </thead>
                                        <tbody id="dynamic_field">
                                            <tr>
                                                <td><select class="form-control id_line select2_" style="width:100%" name="kode_line[]">
                                                        <option value="" selected>Pilih Line</option>
                                                        @foreach($kode_line as $kode)
                                                        <option value="{{ $kode['id'] }}">{{ $kode['division']['name']."-".$kode['description'] }}</option>
                                                        @endforeach
                                                    </select>
                                                <td><input type="number" class="form-control" name="batas_penggunaan[]" id="batas_penggunaan" autocomplete="off" placeholder="Batas Penggunaan" min="1"> </td>
                                                <td>
                                                    <button type="button" name="addnew" id="addnew" onclick=";" class="btn btn-success btn-round btn-sm" class="btn-xs btn-success">+</button>
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                                <button type="submit" class="btn btn-primary" style="float: right" onclick="if (!confirm('Buat permintaan barang baru?')) { return false }">Simpan</button>
                                <br><br><br>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
@section('js')
<script>
    $('.select2').select2({
        width: '100%',
    });
    $('.select2_').select2({
        width: '100%',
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

        var i = 0;
        $('#addnew').click(function() {
            i++;
            
            // 1. Pastikan data PHP di-encode ke JSON
            var jsonData = <?php echo json_encode($kode_line); ?>;
            
            // 2. Buat baris baru dengan ID unik untuk select
            var newRow = '<tr id="row'+i+'" height="75px">' +
                '<td>' +
                    '<select name="kode_line[]" id="kode_line_'+i+'" class="form-control select_line" required>' +
                        '<option value="" disabled selected>Pilih Line</option>' +
                    '</select>' +
                '</td>' +
                '<td>' +
                    '<input type="number" class="form-control" name="batas_penggunaan[]" placeholder="Batas Penggunaan" min="1" required>' +
                '</td>' +
                '<td>' +
                    '<button type="button" id="'+i+'" class="btn btn-danger btn-round btn-sm btn_remove">x</button>' +
                '</td>' +
            '</tr>';

            $('#dynamic_field').append(newRow);

            // 3. Targetkan HANYA select yang baru dibuat berdasarkan ID-nya
            var currentSelect = $('#kode_line_' + i);

            // 4. Isi option ke select tersebut
            $.each(jsonData, function(index, item) {
                currentSelect.append($("<option></option>")
                    .attr("value", item.id)
                    .text(item.division.name + " - " + item.description));
            });

            // 5. Inisialisasi Select2 hanya pada baris ini
            currentSelect.select2({
                width: '100%',
                placeholder: "Pilih Line"
            });
        });
        $(document).on('click', '.btn_remove', function() {
            var button_id = $(this).attr("id");
            i--;
            $('#row' + button_id + '').remove();
        });
    });
</script>
@stop