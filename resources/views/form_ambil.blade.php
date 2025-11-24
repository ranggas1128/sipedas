<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="">
    <meta name="author" content="">

    <title>Form Peminjaman Kendaraan</title>

    <link href="{{ asset('css/bootstrap.css') }}" rel="stylesheet">
    <link href="{{ asset('css/sb-admin.css') }}" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('font-awesome/css/font-awesome.min.css') }}">
</head>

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
                <li ><a href="{{ route('dashboard') }}"><i class="fa fa-home"></i> HomePage</a></li>
                <li class="dropdown user-dropdown">
                    <a href="#" class="dropdown-toggle" data-toggle="dropdown"><i class="fa fa-motorcycle"></i> Kendaraan <b class="caret"></b></a>
                    <ul class="dropdown-menu">
                        <li><a href="{{ route('kendaraan.add') }}"><i class="fa fa-plus"></i> Tambah Kendaraan</a></li>           
                        <li><a href="{{ route('list.kendaraan') }}"><i class="fa fa-table"></i> List Kendaraan</a></li>
                        <li><a href="{{ route('form_pinjam') }}"><i class="fa fa-file"></i> Form Peminjaman Kendaraan</a></li>
                        <li class="active"><a href="{{ route('form_pengembalian') }}"><i class="fa fa-file"></i> Form Pengembalian Kendaraan</a></li>
                    </ul>
                </li>
                <li><a href="{{ route('list.riwayat') }}"><i class="fa fa-file"></i> E-Karcis</a></li>
            </ul>

            <ul class="nav navbar-nav navbar-right navbar-user">             
                <li class="dropdown user-dropdown">
                    <a href="#" class="dropdown-toggle" data-toggle="dropdown">
                        <i class="fa fa-user"></i> 
                        {{ Auth::user()->nama }}
                        <b class="caret"></b>
                    </a>
                    <ul class="dropdown-menu">
                        <li><a href="{{ route('profile') }}"><i class="fa fa-user"></i> Profile</a></li>           
                        <li class="divider"></li>
                        <li><a href="{{ route('logout') }}"><i class="fa fa-power-off"></i> Log Out</a></li>
                    </ul>
                </li>
            </ul>
        </div><!-- /.navbar-collapse -->
    </nav>

    <!-- Page Content -->

        <!-- Sidebar -->
        <!-- Your existing sidebar code -->
    
        <!-- Page Content -->
        <div id="page-wrapper">
            <div class="container">
                <h1>Form Pengambilan Kendaraan yang Dipinjam</h1>
                @if (session('success'))
                    <div class="alert alert-success">
                        {{ session('success') }}
                    </div>
                @endif
                <form action="{{ route('submit.form_pengembalian') }}" method="POST">
                    @csrf
                    <div class="form-group">
                        <label for="nopol">Nopol:</label>
                        <select class="form-control" id="nopol" name="nopol" required>
                            <option value="">Pilih Nopol</option>
                            @foreach($kendaraan as $k)
                                <option value="{{ $k->nopol }}" data-jenis="{{ $k->jenis }}">{{ $k->nopol }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="jenis">Jenis:</label>
                        <input type="text" class="form-control" id="jenis" name="jenis" readonly>
                    </div>
                    <div class="form-group">
                        <label for="npm_peminjam">NPM Peminjam:</label>
                        <input type="number" class="form-control" id="npm_peminjam" name="npm_peminjam" required readonly>
                    </div>

                    <button type="submit" class="btn btn-primary">Submit</button>
                    <a href="{{ route('dashboard') }}" class="btn btn-secondary">Cancel</a>
                </form>
            </div>
        </div><!-- /#page-wrapper -->
    </div><!-- /#wrapper -->
    
    <!-- JavaScript -->
    <script src="{{ asset('js/jquery-1.10.2.js') }}"></script>
    <script src="{{ asset('js/bootstrap.js') }}"></script>
    <script>
        $(document).ready(function() {
            $('#nopol').on('change', function() {
                var selectedOption = $(this).find('option:selected');
                var jenis = selectedOption.data('jenis');
                var nopol = selectedOption.val();
                
                // Fetch jenis from data attribute
                $('#jenis').val(jenis);
    
                // Fetch NPM from user table based on selected nopol
                $.ajax({
                    url: '/fetch-npm',
                    type: 'GET',
                    data: { nopol: nopol },
                    success: function(response) {
                        var npmPeminjam = response.npm;
                        $('#npm_peminjam').val(npmPeminjam);
                    },
                    error: function(xhr, status, error) {
                        console.error(xhr.responseText);
                    }
                });
            });
        });
    </script>
    
    
    
    

</body>
</html>
