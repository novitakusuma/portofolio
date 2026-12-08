@extends('layouts.master')
@section('content')
<div class="main-panel">
    <div class="content">
        <div class="page-inner">
			<div class="page-header">
				
			</div>
            <div class="row">
				<div class="col-md-12">
                    <div class="card">
                        <div class="card-body">
                            Selamat datang di sistem Inventory Fagetti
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
    $('.select2').select2({ 
        width: '100%' 
    });
</script>
@stop