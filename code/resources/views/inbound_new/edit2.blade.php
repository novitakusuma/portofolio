
    @foreach($datas as $edit)
    <!-- /.content -->
    <div class="modal fade" id="edit-sat_{{$data->id}}">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span></button>
                    <h4 class="modal-title">EDIT SATUAN</h4>
                </div>
                <form role="form" action="{{ route('satuan.update', $data->id) }}" method="post">
                    <div class="modal-body">
                        <!-- form start -->
                        {{ csrf_field() }}
                        {{ method_field('put') }}
                        <div class="box-body"> 
                            <div class="row">
                            <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="username">DIBUAT OLEH</label>
                                        <input type="text" class="form-control" name="dibuat_oleh" value="{!! Auth::user()->name !!}" readonly>
                                    </div>
                                    <div class="form-group">
                                        <label>TANGGAL PERMINTAAN</label>
                                        <span class="text-red" style="font-size:8pt"> *harus di isi</span>
                                        <div class="input-group date">
                                            <div class="input-group-addon">
                                                <i class="fa fa-calendar"></i>
                                            </div>
                                            <input autocomplete="off" type="text" data-date-format="dd/mm/yyyy" class="form-control pull-right datepicker" placeholder="dd/mm/yyyy" name="tgl_permintaan" required value="{!! Carbon\Carbon::parse($edit->tgl_permintaan)->format('d/m/Y') !!}">
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="name">DIMINTA OLEH</label>
                                        <span class="text-red" style="font-size:8pt"> *harus di isi</span>
                                        <input required value="{!! $edit->diminta_oleh !!}" autocomplete="off" type="text" class="form-control" placeholder="isi diminta oleh" name="diminta_oleh">
                                    </div>
                                    <div class="form-group">
                                        <label for="name">DEPARTEMEN YANG MINTA</label>
                                        <span class="text-red" style="font-size:8pt"> *harus di isi</span>
                                        <input required value="{!! $edit->departemen !!}" autocomplete="off" type="text" class="form-control" placeholder="isi departemen yang minta" name="departemen">
                                    </div>
                                </div>
                                <hr>
                                <div class="col-md-12">
                                    <div class="table-responsive">
                                        <table class="table table-striped" id="tb_item">
                                            <thead>
                                                <tr>
                                                    <th style="width:200px">NAMA BARANG</th>
                                                    <th style="width:100px">QTY</th>
                                                    <th>SATUAN</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach($edit->get_list as $edit_list)
                                                <tr >
                                                    <td>
                                                        <select name="id_barang[0]" id="id_barang" class="form-control select2" style="width:100%">
                                                            <option value="" disabled selected>Pilih Barang</option>
                                                            @foreach ($brg as $barang)
                                                            <option id="barang-{{$barang->id}}" value="{{ $barang->id }}" data-nama_barang="{{$barang->nama_barang}}" data-satuan="{{$barang['get_sat']['nama_satuan']}}" @if($edit_list->id_barang == $barang->id) selected @endif>{{ $barang->nama_barang}}</option>
                                                            @endforeach
                                                        </select>
                                                    </td>
                                                    <td><input type="number" class="form-control" name="qty[]" autocomplete="off" value="{!! $edit_list->qty_permintaan !!}"></td>
                                                    <td><input type="text" class="form-control" name="satuan[0]" id="satuan" readonly></td>
                                                    <td><button type="button" name="addnew" id="addnew" class="btn btn-success">Tambah List</button></td>
                                                </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- /.box-body -->
                    </div>
                    <div class="modal-footer">
                        <button type="submit" class="btn btn-primary" onclick="if(!confirm('edit satuan ini ?')) { return false }">Simpan</button>
                    </div>
                </form>
            </div>
            <!-- /.modal-content -->
        </div>
        <!-- /.modal-dialog -->
    </div>
    <!-- /.modal -->
    @endforeach