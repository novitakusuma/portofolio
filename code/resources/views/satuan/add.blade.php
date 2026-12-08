<div class="modal fade" id="addModal" tabindex="-1" role="dialog" data-backdrop="static" data-keyboard="false" aria-labelledby="myModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span></button>
            </div>
            <form action="{{ route('satuan_new.store') }}" method="post">
                <div class="modal-body">
                    {{ csrf_field() }}
                    <div class="box-body">
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="nama_satuan">Nama Satuan</label>
                                    <input type="text" class="form-control" placeholder="isi nama satuan"
                                        autocomplete="off" name="nama_satuan" required>
                                </div>
                                <div class="form-group">
                                    <label for="simbol_satuan">Simbol Satuan</label>
                                    <input type="text" class="form-control" placeholder="isi simbol satuan"
                                        autocomplete="off" name="simbol_satuan">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-primary">Simpan</button>
                    <button type="button" class="btn btn-default pull-left" data-dismiss="modal">Close</button>
                </div>
            </form>
        </div>
    </div>
</div>
