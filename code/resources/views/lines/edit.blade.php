@extends('layouts.master')

@section('page')
<style>
.modal {
  z-index: 1050 !important;
}

.modal-backdrop {
  z-index: 1040 !important;
}
</style>
<!-- PAGE CONTENT HERE-->
<ol class="breadcrumb">
    <li><a href="{{ url('/home') }}">Home</a></li>
</ol>
@php 
$text = isset($_GET['q'])? $_GET['q'] : null; 
@endphp
<!-- #LAYOUT-->
<div class="container-fluid">
    <div class="panel-wrapper">
        <!-- #TABLE-->
        <div class="panel panel-default">
            <div class="panel-heading">
                <h4 class="view-header text-uppercase">Lines</h4>
                <div class="row">
                </div> 
            </div>
            <div class="panel-body">
                <form method="POST" action="{{route('lines.update')}}">
                    {{ csrf_field() }}
                    {{ method_field('put') }}
                    <input type="text" type="hidden" value="{{$data->id}}" name="id">
                    <div class="row">
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="nama">Divisi Id</label>
                                <select name="divisi_id" class="form-control" data-plugin="selectpicker" data-live-search="true">
                                    <option value="">Pilih Divisi</option>
                                    @foreach ($divisions as $divisi)
                                    <option {{$divisi->id==$data->division_id?"selected":""}} value="{{$divisi->id}}">{{$divisi->code}}</option>
                                    @endforeach
                                
                                </select>
                            </div>
                            <div class="form-group">
                                <label for="nama">Code</label>
                                <input name="code" type="text" class="form-control" placeholder="code" value="{{$data->code}}" autocomplete="off">
                            </div>
                            <div class="form-group">
                                <label for="nama">Descriptions</label>
                                <input name="description" type="text" class="form-control" placeholder="deskripsi" value="{{$data->description}}"  autocomplete="off">
                            </div>
                            

                        </div>
                    </div>
                    <button type="submit" class="btn btn-primary">Simpan</button>
                </form>
                <!-- END PANEL BODY-->
            </div>
            <!-- END PANEL 4-->
        </div>
        <!-- #ENDTABLE-->
    </div>
</div>
<!-- END PAGE CONTENT-->
@endsection
@section('js')
<script>
    $('#openEdit').on('click', function() {
        $('#editModal').modal('show'); // Memanggil method 'show' pada modal
    });

</script>
@stop