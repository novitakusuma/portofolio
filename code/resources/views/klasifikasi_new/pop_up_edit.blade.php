{{-- <div class="modal fade" id="EditModal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <form action="{{route('klasifikasi.edit')}}" method="post" class="form-horizontal">
             {{csrf_field()}}
             <div class="modal-content">
                <div class="modal-header no-bd">
                    <h5 class="modal-title show_name">Title</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">×</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <input type="hidden" value="" name="id_klasifikasi">
                        <div class="col-sm-12">
                            <div class="form-group form-group-default">
                                <label>Nama</label>
                                <input id="nama" name="nama" type="text" class="form-control form-control-sm" autocomplete="off" placeholder="isi nama subkon" required>
                            </div>
                        </div>

                        <div class="col-sm-12">
                            <div class="form-group form-group-default">
                                <label>Kode</label>
                                <input id="kode" name="kode" type="text" class="form-control form-control-sm" autocomplete="off" placeholder="isi kode subkon" required>
                            </div>
                        </div>

                        <div class="col-sm-12">
                            <div class="form-group form-group-default">
                                <label>Keterangan</label>
                                <textarea id="keterangan" name="keterangan" type="text" class="form-control form-control-sm" autocomplete="off" placeholder="isi keterangan subkon" cols="30" rows="3"></textarea>
                            </div>
                        </div>
                        
                    </div>
                </div>
                <div class="modal-footer no-bd">
                    <button type="button" class="btn btn-danger btn-xs" data-dismiss="modal">tutup</button>
                    <button type="submit" id="submit" class="btn btn-primary btn-xs">simpan</button>
                </div>
            </div>
        </form>
    </div>
</div> --}}

<div class="modal fade" id="EditModal">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span></button>
                <h4 class="modal-title">Edit</h4>
            </div>
            <form action="{{route('klasifikasi.edit')}}" method="post" method="post">
                {{ csrf_field() }}
                <div class="modal-body">
                    <div class="row">
                        <input type="hidden" value="" name="id_klasifikasi">
                        <div class="col-sm-12">
                            <div class="form-group form-group-default">
                                <label>Nama</label>
                                <input id="nama" name="nama" type="text" class="form-control form-control-sm" autocomplete="off" placeholder="isi nama subkon" required>
                            </div>
                        </div>

                        <div class="col-sm-12">
                            <div class="form-group form-group-default">
                                <label>Kode</label>
                                <input id="kode" name="kode" type="text" class="form-control form-control-sm" autocomplete="off" placeholder="isi kode subkon" required>
                            </div>
                        </div>

                        <div class="col-sm-12">
                            <div class="form-group form-group-default">
                                <label>Keterangan</label>
                                <textarea id="keterangan" name="keterangan" type="text" class="form-control form-control-sm" autocomplete="off" placeholder="isi keterangan subkon" cols="30" rows="3"></textarea>
                            </div>
                        </div>
                        
                    </div>
                </div>
                <div class="modal-footer no-bd">
                    <button type="button" class="btn btn-danger btn-xs" data-dismiss="modal">tutup</button>
                    <button type="submit" id="submit" class="btn btn-primary btn-xs">simpan</button>
                </div>
            </form>
        </div>
        <!-- /.modal-content -->
    </div>
    <!-- /.modal-dialog -->
</div>
<!-- /.modal -->