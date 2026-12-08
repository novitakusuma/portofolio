<div class="modal fade" id="modal-form">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span></button>
                <h4 class="modal-title">Buat Baru</h4>
            </div>
            <form role="form" action="" method="post">
                    {{ csrf_field() }}
                    {{ method_field('put') }}
                <div class="modal-body">
                    <!-- form start -->
                    <div class="box-body">
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="kd_lokasi">Kode Lokasi</label>
                                    <span class="text-red" style="font-size:8pt"> *harus di isi</span>
                                    <input required autocomplete="off" type="text" class="form-control"
                                        placeholder="isi nama lokasi" name="kd_lokasi">
                                </div>
                                <div class="form-group">
                                    <label for="nm_lokasi">Nama Lokasi</label>
                                    <span class="text-red" style="font-size:8pt"> *harus di isi</span>
                                    <input required autocomplete="off" type="text" class="form-control"
                                        placeholder="isi kode lokasi" name="nm_lokasi">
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
        <!-- /.modal-content -->
    </div>
    <!-- /.modal-dialog -->
</div>
<!-- /.modal -->