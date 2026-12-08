@extends('layouts.master')
@section('content')
<div class="main-panel">
    <div class="content">
        <div class="page-inner">
			<div class="page-header">
				<h4 class="page-title">History</h4>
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
						<a href="#">History</a>
					</li>
                    <li class="separator">
						<i class="flaticon-right-arrow"></i>
					</li>
					<li class="nav-item">
						<a href="{!! url('history_in_out') !!}">History In dan Out </a>
					</li>
				</ul>
			</div>
            <div class="row">
				<div class="col-md-12">
                    <div class="card">
                        <div class="card-header">
                            <div class="d-flex align-items-center">
                                <h4 class="card-title">Download History In dan Out Barang</h4>
                            </div>
                        </div>
                        <div class="card-body">
                            <form role="form" action="{{ url('downloadExcel') }}" method="get">
                                <div class="box-body">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label>Tanggal Mulai</label>
                                                <div class="input-group date">
                                                    <input type="date" class="form-control" placeholder="dd/mm/yyyy" name="tanggal_mulai" autocomplete="off" required>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label>Tanggal Selesai</label>
                                                <div class="input-group date">
                                                    <input type="date" class="form-control" placeholder="dd/mm/yyyy" name="tanggal_selesai" autocomplete="off" required>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <button type="submit" class="btn btn-primary" style="float: right" onclick="if(!confirm('data akan didownload (.xlxs) ?')) { return false }">Export Data</button>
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
<script >
</script>
@stop