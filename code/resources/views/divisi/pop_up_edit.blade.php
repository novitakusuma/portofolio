
<!-- /.content -->
<div class="modal fade" id="EditModal" tabindex="-1" role="dialog" data-backdrop="static" data-keyboard="false" aria-labelledby="myModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span></button>
                <h4 class="modal-title">Edit</h4>
            </div>
            <form action="{{route('divisions.update')}}" method="post">
                <div class="modal-body">
                    {{ csrf_field() }}
                    {{ method_field('put') }}
                    <div class="box-body">
                        <input type="hidden" value="" name="id" id="id">
                        <div class="form-group">
                            <label for="nominal">Nama</label>
                            <input name="code" type="text" class="form-control" id="code" placeholder="Code" autocomplete="off">
                        </div>
                    </div>
                    <!-- /.box-body -->
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-default pull-left" data-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary">Simpan</button>
                </div>
            </form>
        </div>
        <!-- /.modal-content -->
    </div>
    <!-- /.modal-dialog -->
</div>
<!-- /.modal -->