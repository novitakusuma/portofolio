<div class="modal fade" id="addModalKlaTiga" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <form action="{{route('klasifikasi.tiga')}}" method="post">
            {{csrf_field()}}
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Klasifikasi 3</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">×</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-sm-12">
                            <div class="form-group">
                                <label for="klasifikasi_satu">Klasifikasi 1:</label>
                                <select name="klasifikasi_satu_id" class="form-control klasifikasi_satu select2" id="klasifikasi_satu" data-plugin="selectpicker" data-live-search="true" required>
                                    <option value="">Pilih Klasifikasi Satu</option>
                                    @foreach ($klasifikasi_satu as $satu)
                                    <option value="{{$satu->id}}">{{$satu->name}}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="col-sm-12">
                            <div class="form-group">
                                <label for="klasifikasi_dua">Klasifikasi 2:</label>
                                <select name="klasifikasi_dua_id" class="form-control klasifikasi_dua select2" id="klasifikasi_dua" required>
                                
                                </select>
                            </div>
                        </div>
                        <div class="col-sm-12">
                            <div class="form-group form-group-default">
                                <label>Code</label>
                                <input id="code" name="code" type="text" class="form-control form-control-sm" autocomplete="off" placeholder="isi code" required>
                            </div>
                        </div>

                        <div class="col-sm-12">
                            <div class="form-group form-group-default">
                                <label>Nama</label>
                                <input id="name" name="name" type="text" class="form-control form-control-sm" autocomplete="off" placeholder="isi nama" required>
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
</div>