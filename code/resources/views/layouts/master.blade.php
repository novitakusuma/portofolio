<!DOCTYPE html>
<html>
@include('layouts.headscript')
@section('css')
@show

<body class="hold-transition skin-blue sidebar-mini">
<!-- Site wrapper -->
<div class="wrapper">
@include('layouts.header')
@include('layouts.sidebar')

@yield('content') 

@include('layouts.footer')
  <div class="control-sidebar-bg"></div>
</div>
<!-- ./wrapper -->
@include('layouts.footer_script')
@section('js')
@show
</body>
</html>
