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
                <li><a href="{{ route('admin.kendaraan') }}"><i class="fa fa-table"></i> Kendaraan</a></li>
                <li class="active"><a href="{{ route('admin.security') }}"><i class="fa fa-edit"></i> Security</a></li>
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
                <h1>Security Data</h1>
                <form action="/admin/security/search" class=form-inline method="GET">
                    <input type="search" name='search' class="form-control" placeholder="Search" id="search">
                    <button type="submit" class="btn btn-default" id="search-button"><i class="fa fa-search"></i></button>
                    </form>
                <form class="navbar-form navbar-right" role="search">
                    <div class="form-group">
                        <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#tambahSecurityModal"><i class="fa fa-plus"></i> Tambah Security</button>
                    </div>
     
                </form>
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>ID Security</th>
                            <th>Username</th>
                            <th>Nama</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody id="security-table">
                        @php $nomor = $securities->firstItem(); @endphp
                        @foreach($securities as $security)
                        <tr>
                            <td>{{ $security->id_security }}</td>
                            <td>{{ $security->username }}</td>
                            <td>{{ $security->nama }}</td>
                            <td>
                                <a href="{{ route('admin.security.edit', ['id' => $security->id_security]) }}" class="btn btn-primary">Edit</a>
                                <form action="{{ route('admin.security.delete', $security->id_security) }}" method="POST" class="delete-form" style="display:inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger">Delete</button>
                                </form>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
                <p class="large-text">Showing {{ $securities->firstItem() }} - {{ $securities->lastItem() }} of {{ $securities->total() }} total data</p>
                <div class="text-right">
                    {{ $securities->links('pagination::bootstrap-4') }}
                </div>
            </div>
        </div><!-- /.row -->

    </div><!-- /#page-wrapper -->

</div><!-- /#wrapper -->



<!-- Modal for Adding Security -->
<div class="modal fade" id="tambahSecurityModal" tabindex="-1" role="dialog" aria-labelledby="tambahSecurityModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="tambahSecurityModalLabel">Tambah Security</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form method="POST" action="{{ route('admin.security.store') }}">
                    @csrf
                    <div class="form-group">
                        <label for="username">Username</label>
                        <input type="text" class="form-control" id="username" name="username" required>
                    </div>
                    <div class="form-group">
                        <label for="nama">Nama</label>
                        <input type="text" class="form-control" id="nama" name="nama" required>
                    </div>
                    <div class="form-group">
                        <label for="password">Password</label>
                        <input type="password" class="form-control" id="password" name="password" value="upnbelanegara">
                        <small class="form-text text-muted">Password default adalah upnbelanegara</small>
                    </div>
                    <button type="submit" class="btn btn-primary">Simpan</button>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- JavaScript -->
<script src="{{ asset('js/jquery-1.10.2.js') }}"></script>
<script src="{{ asset('js/bootstrap.js') }}"></script>

<!-- Page Specific Plugins -->
<script src="http://cdnjs.cloudflare.com/ajax/libs/raphael/2.1.0/raphael-min.js"></script>
<script src="http://cdn.oesmith.co.uk/morris-0.4.3.min.js"></script>
<script src="{{ asset('js/morris/chart-data-morris.js') }}"></script>
<script src="{{ asset('js/tablesorter/jquery.tablesorter.js') }}"></script>
<script src="{{ asset('js/tablesorter/tables.js') }}"></script>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
    $(document).ready(function() {
       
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
