<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="">
    <meta name="author" content="">

    <title>List Kendaraan</title>

    <link href="{{ asset('css/bootstrap.css') }}" rel="stylesheet">
    <link href="{{ asset('css/sb-admin.css') }}" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('font-awesome/css/font-awesome.min.css') }}">
    <style>
        .table td,
        .table th {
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
        .btn-checklist {
            color: white;
            border: none;
            padding: 5px 10px;
            cursor: pointer;
            border-radius: 3px;
        }
        .btn-checklist {
            background-color: rgb(29, 75, 175);
        }
       
        .alert-success, .alert-danger {
            display: none;
            margin-top: 20px;
        }
        .no-kendaraan {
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
        .search-form {
    display: flex;
    justify-content: flex-end;
    margin-bottom: 20px;
    align-items: center; /* Menyamakan tinggi input dan tombol */
}

.search-form .form-group {
    margin-bottom: 0; /* Menghilangkan margin bawah dari form-group */
    margin-right: 10px; /* Jarak antara input dan tombol */
    flex: 1; /* Membuat input mengambil sisa ruang */
}

.search-form .btn {
    padding: 6px 12px; /* Padding yang sama dengan tombol default Bootstrap */
}
.search-input {
    width: 100px; /* Atur lebar input sesuai kebutuhan */
}
.btn-delete {
    background-color: red;
    border-radius: 3px;
    padding: 5px 10px;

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
                        <li class="active"><a href="{{ route('list.kendaraan') }}"><i class="fa fa-table"></i> List Kendaraan</a></li>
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
            <h1>List Kendaraan</h1>

            <!-- Search Form -->
            <form class="search-form" role="search">
                <div class="form-group">
                    <input type="text" class="form-control" placeholder="Search" id="search-kendaraan">
                </div>
                <button type="button" class="btn btn-default" id="search-button-kendaraan"><i class="fa fa-search"></i></button>
            </form>
            
            <!-- List Kendaraan -->
            <div class="table-responsive mt-4">
                <table class="table table-bordered table-hover">
                    <thead>
                        <tr>
                            <th>NOPOL</th>
                            <th>Jenis</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($kendaraan as $k)
                        <tr>
                            <td>
                                {{ $k->nopol }}
                                @if($k->nopol == $userNopol)
                                    (utama)
                                @endif
                            </td>
                            <td>{{ $k->jenis }}</td>
                            <td>
                                @if($k->status == 'sedang dipinjam')
                                    @if($k->driver == Auth::user()->npm)
                                        @php
                                            $owner = \App\Models\User::where('npm', $k->kepemilikan)->first();
                                        @endphp
                                        @if($owner)
                                            Pinjam dari {{ $owner->nama }}
                                        @else
                                            {{ $k->status }}
                                        @endif
                                    @else
                                        @php
                                            $borrower = \App\Models\User::where('nopol', $k->nopol)->first();
                                        @endphp
                                        @if($borrower)
                                            sedang dipinjam {{ $borrower->nama }}
                                        @else
                                            {{ $k->status }}
                                        @endif
                                    @endif
                                @else
                                    {{ $k->status }}
                                @endif
                            </td>
                            <td>
                                <button class="btn-checklist" data-nopol="{{ $k->nopol }}" data-status="{{ $k->status }}" title="Pilih sebagai kendaraan utama">
                                    <i class="fa fa-check"></i>
                                </button>
                                <button class=" btn-delete btn btn-danger" data-nopol="{{ $k->nopol }}" title="Delete" @if($k->status == 'sedang dipinjam') disabled style="background-color: lightgrey; cursor: not-allowed;" @endif>
                                    Delete
                                </button>
                                
                            </td>
                        </tr>
                        
                        
                        @empty
                        <tr>
                            <td colspan="4" class="no-kendaraan">
                                Kendaraan Tidak Ditemukan, silahkan tambah kendaraan di menu Kendaraan > <a href="{{ route('kendaraan.add') }}">Tambah kendaraan</a>.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
                <div class="d-flex justify-content-center">
                    {{ $kendaraan->links() }}
                </div>
                <div class="alert alert-success" id="update-success">
                    Nopol updated successfully!
                </div>
                <div class="alert alert-danger" id="update-failure">
                    Gagal, silahkan pilih kendaraan lain atau cabut status kendaraan dipinjam.
                </div>
            </div>
            
           
            
        </div>
    </div><!-- /#page-wrapper -->

</div><!-- /#wrapper -->

<!-- JavaScript -->
<script src="{{ asset('js/jquery-1.10.2.js') }}"></script>
<script src="{{ asset('js/bootstrap.js') }}"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script> <!-- Include SweetAlert 2 library -->

<script>
$(document).ready(function() {
    $('#search-kendaraan').on('input', function() {
        var searchText = $(this).val().toLowerCase();
        $('#page-wrapper table tbody tr').filter(function() {
            $(this).toggle($(this).text().toLowerCase().indexOf(searchText) > -1);
        });
    });

    // Handle click on checklist button
    $('.btn-checklist').on('click', function() {
        var nopol = $(this).data('nopol');
        var status = $(this).data('status');
        var driver = $(this).data('driver');
        var kepemilikan = '{{ Auth::user()->npm }}'; // Tambahkan variabel kepemilikan
        
        if (status === 'sedang dipinjam' && kepemilikan !== '{{ Auth::user()->npm }}') {
            $('#update-failure').show().delay(3000).fadeOut();
        // } else if (status === 'sedang dipinjam' && kepemilikan == '{{ Auth::user()->npm }}') { 
        //     $('#update-failure').show().delay(3000).fadeOut();
        } else {
            $.ajax({
                url: '{{ route("update.nopol") }}',
                type: 'POST',
                data: {
                    _token: '{{ csrf_token() }}',
                    nopol: nopol
                },
                success: function(response) {
                    $('#update-success').text('Nopol updated successfully!').show().delay(3000).fadeOut();
                    location.reload(); // Reload the page to update the UI
                },
                error: function(response) {
                    $('#update-failure').show().delay(3000).fadeOut(); // Display failure alert
                    console.error('Error updating nopol.');
                }
            });
        }
    });

    // Handle click on delete button
    $('.btn-delete').click(function() {
        var status = $(this).data('status');
        if (status === 'sedang dipinjam') {
            // Matikan tombol delete jika status kendaraan sedang dipinjam
            $(this).prop('disabled', true).css('background-color', 'lightgrey').css('cursor', 'not-allowed');
        } else {
            var nopol = $(this).data('nopol');

            // Show confirmation popup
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
                    // If confirmed, redirect to delete route with nopol parameter
                    window.location.href = '/delete-kendaraan/' + nopol;
                }
            });
        }
    });
});

</script>
</body>
</html>
