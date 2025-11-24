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
                <li><a href="{{ route('admin.dashboard') }}"><i class="fa fa-home"></i> HomePage</a></li>
                <li><a href="{{ route('admin.user') }}"><i class="fa fa-user"></i> User</a></li>
                <li  class="active"><a href="{{ route('admin.kendaraan') }}"><i class="fa fa-table"></i> Kendaraan</a></li>
                <li><a href="{{ route('admin.security') }}"><i class="fa fa-edit"></i> Security</a></li>
                <li><a href="{{ route('admin.karcis') }}"><i class="fa fa-file"></i> E-karcis</a></li>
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
                <h1>Kendaraan Data</h1>
                <form action="/admin/kendaraan/search" class=form-inline method="GET">
                    <input type="search" name='search' class="form-control" placeholder="Search" id="search">
                    <button type="submit" class="btn btn-default" id="search-button"><i class="fa fa-search"></i></button>
                    </form>
                <form class="navbar-form navbar-right" role="search">
                    <div class="form-group">
                        <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#tambahKendaraanModal"><i class="fa fa-plus"></i> Tambah Kendaraan</button>
                  
                    </div>
               
                </form>
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>No. Polisi</th>
                            <th>Jenis</th>
                            <th>Status</th>
                            <th>Report</th>
                            <th>Kepemilikan</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody id="kendaraan-table">
                        @php $nomor = $kendaraan->firstItem(); @endphp
                        @foreach($kendaraan as $data)
                        <tr>
                            <td>{{ $nomor++ }}</td>
                            <td>{{ $data->nopol }}</td>
                            <td>{{ $data->jenis }}</td>
                            <td>{{ $data->status }}</td>
                            <td>{{ $data->stts == 'Checked-In' ? 'Checked-In' : 'Checked-Out' }}</td>
                            <td>
                                @if ($data->user)
                                    {{ $data->kepemilikan }} ({{ $data->user->nama ?? 'User Not Found' }})
                                @else
                                    {{ $data->kepemilikan }} (User Not Found)
                                @endif
                            </td>
                    
                            <td>
                                <a href="{{ route('admin.kendaraan.edit', ['nopol' => $data->nopol]) }}" class="btn btn-primary">Edit</a>
                                <form action="{{ route('admin.kendaraan.delete', ['nopol' => $data->nopol]) }}" method="POST" class="delete-form" style="display:inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger">Delete</button>
                                </form>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                    
                </table>
                <div class="row">
                    <div class="col-md-6">
                        <p class="large-text">Showing {{ $kendaraan->firstItem() }}-{{ $kendaraan->lastItem() }} of {{ $kendaraan->total() }} total data</p>
                    </div>
                    <div class="col-md-6 text-right">
                        {{ $kendaraan->links('pagination::bootstrap-4') }}
                    </div>
                </div>
               
            </div>
        </div><!-- /.row -->

    </div><!-- /#page-wrapper -->

</div><!-- /#wrapper -->

<!-- Modal for Adding Kendaraan -->
<div class="modal fade" id="tambahKendaraanModal" tabindex="-1" role="dialog" aria-labelledby="tambahKendaraanModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="tambahKendaraanModalLabel">Tambah Kendaraan</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form method="POST" action="{{ route('admin.kendaraan.store') }}">
                    @csrf
                    <div class="form-group">
                        <label for="nopol">Nopol</label>
                <input type="text" id="nopol" name="nopol" required class="form-control @error('nopol') error @enderror">
                <small id="nopolHelpBlock" class="form-text text-muted">Contoh : L 9999 ZZ</small>
                @error('nopol')
                    <div class="error-message">{{ $message }}</div>
                @enderror
                <div id="nopol-error" class="error-message" style="display: none;">Tolong isi nopol sesuai format!!</div>
                    </div>
                    <div class="form-group">
                        <label for="jenis">Jenis</label>
                        <input type="text" class="form-control" id="jenis" name="jenis" required>
                    </div>
                    <div class="form-group">
                    </div>
                    <div class="form-group">
                        <label for="kepemilikan">Kepemilikan</label>
                        <select class="form-control" id="kepemilikan" name="kepemilikan" required>
                            @foreach($users as $user)
                                <option value="{{ $user->npm }}">{{ $user->nama }}</option>
                            @endforeach
                        </select>
                    </div>
                    <button type="submit" class="btn btn-primary">Simpan</button>
                </form>
            </div>
        </div>
    </div>
</div>



<!-- JavaScript -->
<script src="{{ asset('js/jquery-1.10.2.js') }}"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="{{ asset('js/bootstrap.js') }}"></script>

<script>
$(document).ready(function() {
    $('#nopol').on('input', function() {
    var value = $(this).val();
    if (!(/^[A-Za-z]{1,2}\s[0-9]{1,4}\s[A-Za-z]{0,3}$/.test(value))) {
        $('#nopol-error').show();
    } else {
        $('#nopol-error').hide();
    }
    });
        $('.delete-form').submit(function(e) {
            e.preventDefault();
            var form = this;
            Swal.fire({
                title: 'Are you sure?',
                text: "You won't be able to revert this!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Yes, delete it!'
            }).then((result) => {
                if (result.isConfirmed) {
                    form.submit();
                }
            });
        });
});
</script>
</body>
</html>
