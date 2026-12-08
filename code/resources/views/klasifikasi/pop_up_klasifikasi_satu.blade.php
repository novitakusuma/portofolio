<div class="modal fade" id="addModalKlaSatu" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <form action="{{route('klasifikasi.satu')}}" method="post">
                {{csrf_field()}}
                <div class="modal-header no-bd">
                    <h5 class="modal-title">
                        <span class="fw-mediumbold"> TAMBAH DATA KLASIFIKASI </span>
                    </h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <!-- <div class="col-sm-12">
                            <div class="form-group ">
                                <label for="nama">KODE</label>
                                <input name="code" type="text" class="form-control" placeholder="Kode"  autocomplete="off" readonly>
                            </div>
						</div> -->
                        <div class="col-sm-12">
                            <div class="form-group ">
                                <label for="nama">NAMA KLASIFIKASI</label>
                                <input name="name" type="text" class="form-control" placeholder="Nama Klasifikasi Satu" autocomplete="off" required>
                            </div>
						</div>
                    </div>
                    <div class="modal-footer no-bd">
                        <button type="submit" class="btn btn-primary">Simpan</button>
                        <button type="button" class="btn btn-danger" data-dismiss="modal">Tutup</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>