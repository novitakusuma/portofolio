
<!-- /.content -->
<div class="modal fade" id="addModal" tabindex="-1" role="dialog" data-backdrop="static" data-keyboard="false" aria-labelledby="myModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span></button>
            </div>
            <form action="{{route('lines.store')}}" method="post">
                <div class="modal-body">
                    {{ csrf_field() }}
                    <div class="box-body">
                        <div class="form-group">
                            <label for="divisi">Pilih Divisi</label>
                            <select class="form-control select2" name="divisi_id" id="divisi">
                                <option value="">Pilih Divisi</option>
                                @foreach ($divisions as $divisi)
                                <option value="{{$divisi->id}}">{{$divisi->code}}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="nominal">Code</label>
                            <input name="code" type="text" class="form-control" id="code" placeholder="Code" autocomplete="off">
                        </div>
                        <div class="form-group">
                            <label for="supplier">Deskripsi</label>
                            <input name="description" type="text" class="form-control" id="nama" placeholder="Description" autocomplete="off">
                        </div>
                    </div>
                    <!-- /.box-body -->
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-primary">Simpan</button>
                    <button type="button" class="btn btn-default pull-left" data-dismiss="modal">Close</button>
                </div>
            </form>
        </div>
        <!-- /.modal-content -->
    </div>
    <!-- /.modal-dialog -->
</div>
<!-- /.modal -->