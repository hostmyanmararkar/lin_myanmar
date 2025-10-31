<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta http-equiv="x-ua-compatible" content="ie=edge">
  <meta name="csrf-token" content="{{ csrf_token() }}">

  <title>Dashboard</title>
  <link rel="shortcut icon" href="{{asset('imgs/lmp-logo.png')}}">
  <link rel="stylesheet" href="{{asset('mixed/css/app.css')}}">
  <link rel="stylesheet" href="https://cdn.datatables.net/1.10.20/css/jquery.dataTables.min.css">
    

</head>  

<body class="hold-transition sidebar-mini">
  <div class="wrapper" id="app">

    @include('layout.dashboard.navbar')
    @include('layout.dashboard.sidebar')

    <!-- Content Wrapper. Contains page content -->
    <div class="content-wrapper pt-3">
      @yield('content')
    </div>
    <!-- /.content-wrapper -->

    @include('layout.dashboard.footer')

  </div>
  <!-- ./wrapper -->

  <script src="{{asset('mixed/js/app.js')}}"></script>
  <script src="https://cdn.datatables.net/1.10.20/js/jquery.dataTables.min.js"></script>
  <script>
    $(document).ready(function() {
        $('#slides').DataTable();
    } );
  </script>

</body>

</html>