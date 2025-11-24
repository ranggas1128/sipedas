<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="">
    <meta name="author" content="">

    <title>Riwayat Check-in/Check-out</title>

    <link href="{{ asset('css/bootstrap.css') }}" rel="stylesheet">
    <link href="{{ asset('css/sb-admin.css') }}" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('font-awesome/css/font-awesome.min.css') }}">
    <style>
        .table td, .table th {
            text-align: center;
        }
        .search-form {
            display: flex;
            justify-content: flex-end;
            margin-bottom: 20px;
        }
        .pagination {
            justify-content: center;
        }
        .alert-success, .alert-danger {
            display: none;
            margin-top: 20px;
        }
        .no-riwayat {
            background-color: lightgray;
            text-align: center;
            padding: 20px;
            margin-top: 20px;
            border-radius: 5px;
        }
        .alert-danger {
            color: white;
            background-color: red;
            padding: 10px;
            border-radius: 3px;
            text-align: center;
        }
    </style>
</head>

<body>

<div id="wrapper">
    <!-- Sidebar -->
    <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation">
        <div class="navbar-header">
            <button type="button" class="navbar-toggle" data-toggle="collapse" data-target=".navbar-ex1-collapse">
                <span class="sr-only">Toggle navigation</span>
                <span class="icon-bar"></span>
                <span class="icon-bar"></span>
                <span class="icon-bar"></span>
            </button>
            <a class="navbar-brand" href="index.html">SIPEDAS</a>
        </div>

        <div class="collapse navbar-collapse navbar-ex1-collapse">
            <ul class="nav navbar-nav side-nav">
                <li class="active"><a href="{{ route('dashboard') }}"><i class="fa fa-home"></i> HomePage</a></li>
                <li class="dropdown user-dropdown">
                    <a href="#" class="dropdown-toggle" data-toggle="dropdown"><i class="fa fa-motorcycle"></i> Kendaraan <b class="caret"></b></a>
                    <ul class="dropdown-menu">
                        <li><a href="{{ route('kendaraan.add') }}"><i class="fa fa-plus"></i> Tambah Kendaraan</a></li>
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
        </div>
    </nav>

    <div id="page-wrapper">
        <div class="container">
            <h1>Riwayat Check-in/Check-out</h1>

            <div class="table-responsive mt-4">
                <table class="table table-bordered table-hover">
                    <thead>
                        <tr>
                            <th>Nomor Karcis</th>
                            <th>NPM Masuk</th>
                            <th>NPM Keluar</th>
                            <th>Waktu Check-in</th>
                            <th>Waktu Check-out</th>
                            <th>Nopol</th>
                            <th>Jenis Kendaraan</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($riwayat as $r)
                            <tr>
                                <td>{{ $r->id_history }}</td>
                                <td>
                                    @if ($r->npm_masuk)
                                        {{ $r->npm_masuk }} ({{ $r->user_masuk->nama ?? 'User Not Found' }})
                                    @else
                                        ANDA BELUM CHECKIN
                                    @endif
                                </td>
                                <td>
                                    @if ($r->npm_out)
                                        {{ $r->npm_out }} ({{ $r->user_out->nama ?? 'User Not Found' }})
                                    @else
                                        ANDA BELUM CHECKOUT
                                    @endif
                                </td>
                                <td>{{ $r->waktu_checkin ?? 'INVALID' }}</td>
                                <td>{{ $r->waktu_checkout ?? 'ANDA BELUM CHECKOUT' }}</td>
                                <td>{{ $r->nopol ?? 'INVALID' }}</td>
                                <td>{{ $r->kendaraan->jenis ?? 'INVALID' }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="no-riwayat">
                                    Riwayat Tidak Ditemukan.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                    
                    
                    
                </table>
                <div class="col-md-6">
                    <p class="large-text">Showing {{ $riwayat->firstItem() }}-{{ $riwayat->lastItem() }} of {{ $riwayat->total() }} total data</p>
                </div>
                <div class="col-md-6 text-right">
                    {{ $riwayat->links('pagination::bootstrap-4') }}
                </div>
            </div>
        </div>
    </div>
</div>

<script src="{{ asset('js/jquery-1.10.2.js') }}"></script>
<script src="{{ asset('js/bootstrap.js') }}"></script>
</body>
</html>
