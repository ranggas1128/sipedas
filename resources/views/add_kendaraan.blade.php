<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="">
    <meta name="author" content="">

    <title>Tambah Kendaraan - USER</title>

    <link href="{{ asset('css/bootstrap.css') }}" rel="stylesheet">
    <!-- Add custom CSS here -->
    <link href="{{ asset('css/sb-admin.css') }}" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('font-awesome/css/font-awesome.min.css') }}">

    <style>
        .error-message {
            color: #a94442;
            background-color: #f2dede;
            border-color: #ebccd1;
            padding: 10px;
            border-radius: 5px;
            margin-top: 10px;
        }
        .error-message ul {
            margin: 0;
            padding: 0;
            list-style: none;
        }
    </style>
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
            <a class="navbar-brand" href="{{ route('dashboard') }}">SB Admin</a>
        </div>

        <!-- Collect the nav links, forms, and other content for toggling -->
        <div class="collapse navbar-collapse navbar-ex1-collapse">
            <ul class="nav navbar-nav side-nav">
                <li ><a href="{{ route('dashboard') }}"><i class="fa fa-home"></i> HomePage</a></li>
                <li class="dropdown user-dropdown">
                    <a href="#" class="dropdown-toggle" data-toggle="dropdown"><i class="fa fa-motorcycle"></i> Kendaraan <b class="caret"></b></a>
                    <ul class="dropdown-menu">
                        <li class="active"><a href="{{ route('kendaraan.add') }}"><i class="fa fa-plus"></i> Tambah Kendaraan</a></li>           
                        <li><a href="{{ route('list.kendaraan') }}"><i class="fa fa-table"></i> List Kendaraan</a></li>
                        <li><a href="{{ route('form_pinjam') }}"><i class="fa fa-file"></i> Form Peminjaman Kendaraan</a></li>
                        <li><a href="{{ route('form_pengembalian') }}"><i class="fa fa-file"></i> Form Pengembalian Kendaraan</a></li>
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
    <div id="page-wrapper">
        <div class="container">
            <h1>Tambah Kendaraan</h1>

            @if(session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif

            @if($errors->any())
                <div class="error-message">
                    <ul>
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form id="kendaraan-form" action="{{ route('kendaraan.store') }}" method="POST">
                @csrf
                <div class="form-group">
                    <label for="nopol">NOPOL (Plat Kendaraan):</label>
                    <input type="text" name="nopol" id="nopol" class="form-control" required>
                    <small id="nopolHelpBlock" class="form-text text-muted">Harap isi sesuai format, Contoh: AA 9999 ZZ</small>
                    <div id="nopol-error" class="error-message" style="display: none;">Tolong isi nopol sesuai format!!</div>
                </div>
                <div class="form-group">
                    <label for="merk">Merk:</label>
                    <select name="merk" id="merk" class="form-control" required>
                        <option value="">Pilih Merk</option>
                        <option value="Honda">Honda</option>
                        <option value="Yamaha">Yamaha</option>
                        <option value="Suzuki">Suzuki</option>
                        <option value="Kawasaki">Kawasaki</option>
                        <option value="Lainnya">Lainnya</option>
                    </select>
                </div>
                <div class="form-group" id="lainnyaMerk" style="display: none;">
                    <label for="lainnya_merk">Merk (Lainnya):</label>
                    <input type="text" name="lainnya_merk" id="lainnya_merk" class="form-control">
                </div>
                <div class="form-group">
                    <label for="model">Model:</label>
                    <input type="text" name="model" id="model" class="form-control" required>
                    <small id="nopolHelpBlock" class="form-text text-muted">Contoh : CB150R , Vario , Scoopy</small>
                </div>
                <div class="form-group">
                    <label for="warna">Warna:</label>
                    <select name="warna" id="warna" class="form-control" required>
                        <option value="">Pilih Warna</option>
                        <option value="Hitam">Hitam</option>
                        <option value="Putih">Putih</option>
                        <option value="Kuning">Kuning</option>
                        <option value="Merah">Merah</option>
                        <option value="Hijau">Hijau</option>
                        <option value="Biru">Biru</option>
<option value="Lainnya">Lainnya</option>
</select>
</div>
<button type="submit" class="btn btn-primary">Add</button>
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
$('#merk').change(function() {
if ($(this).val() == 'Lainnya') {
$('#lainnyaMerk').show();
} else {
$('#lainnyaMerk').hide();
}
});

$('#warna').change(function() {
if ($(this).val() == 'Lainnya') {
$('#lainnyaWarna').show();
} else {
$('#lainnyaWarna').hide();
}
});

$('#nopol').on('input', function() {
var value = $(this).val();
if (!(/^[A-Za-z]{1,2}\s[0-9]{1,4}\s[A-Za-z]{0,3}$/.test(value))) {
$('#nopol-error').show();
} else {
$('#nopol-error').hide();
}
});
});
</script>

</body>
</html>
