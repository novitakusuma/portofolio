<!-- /.content -->
<div class="modal fade" id="edit-list">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span></button>
                <h4 class="modal-title">Edit List Permintaan</h4>
            </div>
            <div class="modal-body">
                <!-- form start -->
                <div class="box-body">
                    <div class="row">
                    <form  action="" role="form" method="post" enctype="multipart/form-data">
                        <div class="modal-body">
                            <!-- form start -->
                            {{ csrf_field() }}
                            {{ method_field('put') }}
                            <div class="box-body">
                                <div class="row">
                                    <div class="col-md-12">
                                        <input type="hidden" id="id_list" name="id_list">
                                        <div class="form-group">
                                            <label for="nama_item">Nama Barang</label>
                                            <select name="nama_barang" class="form-control select2" style="width:100%" id="nama_barang">
                                                <option value="">Pilih Barang</option>
                                                @foreach($brgs as $dt)
                                                <option id="barang-{{$dt->id}}" value="{{ $dt->id }}" data-satuan="{{$dt['get_sat']['nama_satuan']}}" >{{ $dt->nama_barang }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="form-group">
                                            <label for="qty_permintaan">Qty Permintaan</label>
                                            <input type="number" min="1" class="form-control" id="qty_permintaan" name="qty_permintaan">
                                        </div>
                                        <div class="form-group">
                                            <label for="spesifikasi">Spesifikasi</label>
                                            <textarea colspan="3" class="form-control" id="spesifikasi" name="spesifikasi" placeholder="spesifikasi">{{$data['keterangan']}}</textarea>
                                        </div>
                                        <div class="form-group">
                                            <label for="sat_item">Satuan</label>
                                            <input type="text" class="form-control" id="sat_item" name="sat_item">
                                        </div>
                                        <div class="form-group">
                                            <label for="gambar">Gambar</label>
                                            <input type="file" class="form-control" id="gambar" name="gambar">
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- /.box-body -->
                        </div>
                        <div class="modal-footer">
                            <button type="submit" class="btn btn-primary">Simpan</button>
                        </div>
                    </form>
                    </div>
                </div>
                <!-- /.box-body -->
            </div>
        </div>
        <!-- /.modal-content -->
    </div>
    <!-- /.modal-dialog -->
</div>