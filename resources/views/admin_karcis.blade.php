<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="">
    <meta name="author" content="">

    <title>Dashboard - SIPEDAS</title>

    <!-- Bootstrap core CSS -->
    <link href="{{ asset('css/bootstrap.css') }}" rel="stylesheet">
    <!-- Add custom CSS here -->
    <link href="{{ asset('css/sb-admin.css') }}" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('font-awesome/css/font-awesome.min.css') }}">
    <!-- Page Specific CSS -->
    <link rel="stylesheet" href="http://cdn.oesmith.co.uk/morris-0.4.3.min.css">
</head>
<style>
    .small-text {
        font-size: 12px;
        color: grey;
        font-style: italic;
    }
</style>
<body>

<div id="wrapper">

    <!-- Sidebar -->
    <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation">
        <!-- Brand and toggle get grouped for better mobile display -->
        <div class="navbar-header">
            <button type="button" class="navbar-toggle" data-toggle="collapse" data-target=".navbar-ex1-collapse">
                <span class="sr-only">Toggle navigation</span>
                <span class="icon-bar"></span>
                <span class="icon-bar"></span>
                <span class="icon-bar"></span>
            </button>
            <a class="navbar-brand" href="index.html">SIPEDAS</a>
        </div>

        <!-- Collect the nav links, forms, and other content for toggling -->
        <div class="collapse navbar-collapse navbar-ex1-collapse">
            <ul class="nav navbar-nav side-nav">
                <li ><a href="{{ route('admin.dashboard') }}"><i class="fa fa-home"></i> HomePage</a></li>
                <li><a href="{{ route('admin.user') }}"><i class="fa fa-user"></i> User</a></li>
                <li><a href="{{ route('admin.kendaraan') }}"><i class="fa fa-table"></i> Kendaraan</a></li>
                <li><a href="{{ route('admin.security') }}"><i class="fa fa-edit"></i> Security</a></li>
                <li class="active"><a href="{{ route('admin.karcis') }}"><i class="fa fa-file"></i> E-karcis</a></li>
                <li>
                    <a href="#" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                        <i class="fa fa-sign-out"></i> Logout
                    </a>
                    <form id="logout-form" action="{{ route('admin.logout') }}" method="POST" style="display: none;">
                        @csrf
                    </form>
                </li>
                
            </ul>

            <ul class="nav navbar-nav navbar-right navbar-user">
                <li>
                    <p class="navbar-text"><i class="fa fa-user"></i> {{ Auth::guard('admin')->user()->nama ?? 'Guest' }}</p>
                </li>
                
            </ul>

        </div><!-- /.navbar-collapse -->
    </nav>
    <div id="page-wrapper">

        <div class="row">
            <div class="col-lg-12">
                <h1>Riwayat Karcis</h1>
                <form action="/admin/karcis/search" class=form-inline method="GET">
                    <input type="search" name='search' class="form-control" placeholder="Search" id="search">
                    <button type="submit" class="btn btn-default" id="search-button"><i class="fa fa-search"></i></button>
                    </form>
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>Nomor Karcis</th>
                            <th>Waktu Check-in</th>
                            <th>Waktu Check-out</th>
                            <th>ID Security</th>
                            <th>Nama Petugas Security</th>
                            <th>NPM Masuk</th>
                            <th>Nama</th>
                            <th>NPM Keluar</th>
                            <th>Nama</th>
                            <th>Nomor Plat Kendaraan</th>
                            <th>Jenis Kendaraan</th>
                        </tr>
                    </thead>
                    <tbody id="riwayat-table">
                        @foreach($riwayats as $riwayat)
                        <tr>
                            <td>{{ $riwayat->id_history }}</td>
                            <td>{{ $riwayat->waktu_checkin }}</td>
                            <td>{{ $riwayat->waktu_checkout }}</td>
                            <td>{{ $riwayat->id_security }}</td>
                            <td>{{ $riwayat->security->nama }}</td> 
                            <td>{{ $riwayat->npm_masuk }}</td>
                            <td>{{ $riwayat->user->nama }}</td> 
                            <td>{{ $riwayat->npm_out }}</td>
                            <td>{{ $riwayat->userOut->nama }}</td> 
                            <td>{{ $riwayat->nopol }}</td>
                            <td>{{ $riwayat->kendaraan->jenis }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
                <div class="row">
                    <div class="col-md-6">
                        <p class="large-text">Showing {{ $riwayats->firstItem() }}-{{ $riwayats->lastItem() }} of {{ $riwayats->total() }} total data</p>
                    </div>
                    <div class="col-md-6 text-right">
                        {{ $riwayats->links('pagination::bootstrap-4') }}
                    </div>
                </div>
            </div>
        </div>

    </div><!-- /#page-wrapper -->

</div><!-- /#wrapper -->


<!-- JavaScript -->
<script src="{{ asset('js/jquery-1.10.2.js') }}"></script>
<script src="{{ asset('js/bootstrap.js') }}"></script> <!-- Include Bootstrap JavaScript file -->

<!-- Page Specific Plugins -->
<script src="http://cdnjs.cloudflare.com/ajax/libs/raphael/2.1.0/raphael-min.js"></script>
<script src="http://cdn.oesmith.co.uk/morris-0.4.3.min.js"></script>
<script src="{{ asset('js/morris/chart-data-morris.js') }}"></script>
<script src="{{ asset('js/tablesorter/jquery.tablesorter.js') }}"></script>
<script src="{{ asset('js/tablesorter/tables.js') }}"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>




</body>
</html>
