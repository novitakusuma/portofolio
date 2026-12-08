@extends('layouts.master')
@section('content')
<div class="main-panel">
    <div class="content">
        <div class="page-inner">
			<div class="page-header">
				<h4 class="page-title">Ubah Password</h4>
				<ul class="breadcrumbs">
					<li class="nav-home">
						<a href="#">
							<i class="flaticon-home"></i>
						</a>
					</li>
					<li class="separator">
						<i class="flaticon-right-arrow"></i>
					</li>
					<li class="nav-item">
						<a href="#">Ubah Password</a>
					</li>
				</ul>
			</div>
            <div class="row">
				<div class="col-md-12">
                    <div class="card">
                        <div class="card-header">
                            <div class="d-flex align-items-center">
                                <h4 class="card-title">Form Ubah Password </h4>
                            </div>
                        </div>
                        <div class="card-body">
                            <form role="form" action="{{ url('ubah_pass') }}" method="post">
                                {{ csrf_field() }}
                                <div class="box-body">
                                    <div class="row">
                                        <div class="col-md-12">
                                            <div class="form-group">
                                                <label for="nama_siswa">Password Lama</label> 
                                                <span class="text-red" style="font-size:8pt;color:red"> *harus di isi</span>
                                                <input type="password" class="form-control" placeholder="isi password sebelumnya" name="old_password" required autocomplete="off">
                                            </div>
                                            <div class="form-group">
                                                <label for="nama_siswa">Password Baru</label> 
                                                <span class="text-red" style="font-size:8pt;color:red"> *harus di isi</span>
                                                <input type="password" class="form-control" placeholder="isi password baru" name="new_password" required autocomplete="off">
                                            </div>
                                            <div class="form-group">
                                                <label for="nama_siswa">Retype-Password Baru</label> 
                                                <span class="text-red" style="font-size:8pt;color:red"> *harus di isi</span>
                                                <input type="password" class="form-control" placeholder="isi ulang password baru" name="re_password" required autocomplete="off">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <!-- /.box-body -->
                                <div class="box-footer">
                                    <button type="submit" class="btn btn-primary pull-right" onclick="if (!confirm('Password anda akan di ubah ? \npastikan isiannya benar.')) { return false }">Simpan</button>
                                </div>
                            </form>
                        </div>
					</div>
				</div>
            </div>
        </div>
    </div>
</div>
@endsection
@section('js')
@stop