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
    <style>
        /* Remove the arrow for number input */
        input[type=number]::-webkit-outer-spin-button,
        input[type=number]::-webkit-inner-spin-button {
            -webkit-appearance: none;
            margin: 0;
        }
        input[type=number] {
            -moz-appearance: textfield;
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
                <li><a href="{{ route('dashboard') }}"><i class="fa fa-home"></i> HomePage</a></li>
                <li class="dropdown user-dropdown">
                    <a href="#" class="dropdown-toggle" data-toggle="dropdown"><i class="fa fa-motorcycle"></i> Kendaraan <b class="caret"></b></a>
                    <ul class="dropdown-menu">
                        <li><a href="{{ route('kendaraan.add') }}"><i class="fa fa-plus"></i> Tambah Kendaraan</a></li>           
                        <li><a href="{{ route('list.kendaraan') }}"><i class="fa fa-table"></i> List Kendaraan</a></li>
                        <li class="active"><a href="{{ route('form_pinjam') }}"><i class="fa fa-file"></i> Form Peminjaman Kendaraan</a></li>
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
            <h1>Form Peminjaman Kendaraan</h1>
            @if (session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif
            <form id="loanForm" action="{{ route('submit.form_pinjam') }}" method="POST">
                @csrf
                <div class="form-group">
                    <label for="nopol">Nopol:</label>
                    <select class="form-control" id="nopol" name="nopol" required>
                        <option value="">Pilih Nopol</option>
                        @foreach($kendaraan as $k)
                            @if($k->status == 'tidak sedang dipinjam')
                                <option value="{{ $k->nopol }}" data-jenis="{{ $k->jenis }}">{{ $k->nopol }}</option>
                            @endif
                        @endforeach
                    </select>
                </div>
                <div class="form-group">
                    <label for="jenis">Jenis:</label>
                    <input type="text" class="form-control" id="jenis" name="jenis" readonly>
                </div>
                <div class="form-group">
                    <label for="npm_peminjam">NPM Peminjam:</label>
                    <input type="number" class="form-control" id="npm_peminjam" name="npm_peminjam" required>
                    <button type="button" class="btn btn-primary" id="cekBtn" style="margin: 10px 0;">Cek</button>               
                 </div>
                <div class="form-group">
                    <label for="nama_peminjam">Nama Peminjam:</label>
                    <input type="text" class="form-control" id="nama_peminjam" name="nama_peminjam" readonly>
                </div>
                
                <button type="button" class="btn btn-primary" id="submitBtn" disabled>Submit</button>
                <a href="{{ route('dashboard') }}" class="btn btn-secondary">Cancel</a>
            </form>
        </div>
    </div><!-- /#page-wrapper -->

</div><!-- /#wrapper -->

<!-- Confirmation Modal -->
<div class="modal fade" id="confirmationModal" tabindex="-1" role="dialog" aria-labelledby="confirmationModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="confirmationModalLabel">Confirmation</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <p><strong>Nopol:</strong> <span id="modalNopol"></span></p>
                <p><strong>Jenis:</strong> <span id="modalJenis"></span></p>
                <p><strong>NPM Peminjam:</strong> <span id="modalNpmPeminjam"></span></p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-primary" id="confirmSubmitBtn">Confirm</button>
            </div>
        </div>
    </div>
</div>

</body>
</html>

<!-- JavaScript -->
<script src="{{ asset('js/jquery-1.10.2.js') }}"></script>
<script src="{{ asset('js/bootstrap.js') }}"></script>
<script>
    $(document).ready(function() {
        // Event listener for change in 'nopol' selection
        $('#nopol').on('change', function() {
            var selectedOption = $(this).find('option:selected');
            var jenis = selectedOption.data('jenis');
            $('#jenis').val(jenis);
        });

        // Event listener for NPM input change
        $('#npm_peminjam').on('input', function() {
            $('#nama_peminjam').val('');
        });

        // Function to fetch Nama Peminjam based on NPM input
        function fetchNamaPeminjam(npm) {
            $.ajax({
                url: '/fetch-nama-peminjam',
                method: 'POST',
                data: { npm: npm, _token: '{{ csrf_token() }}' },
                success: function(response) {
                    if (response.nama) {
                        $('#nama_peminjam').val(response.nama);
                        $('#modalNamaPeminjam').text(response.nama);
                        $('#submitBtn').prop('disabled', false);
                    } else {
                        $('#nama_peminjam').val('NPM tidak ditemukan');
                        $('#submitBtn').prop('disabled', true);
                    }
                },
                error: function(xhr, status, error) {
                    console.error(error);
                }
            });
        }

        // Event listener for cek button click
        $('#cekBtn').on('click', function() {
            var npm = $('#npm_peminjam').val();
            if (npm) {
                fetchNamaPeminjam(npm);
            } else {
                alert('Silakan masukkan NPM peminjam.');
            }
        });

        // Event listener for submit button click
        $('#submitBtn').on('click', function() {
            // Populate modal with form data
            $('#modalNopol').text($('#nopol option:selected').text());
            $('#modalJenis').text($('#jenis').val());
            $('#modalNpmPeminjam').text($('#npm_peminjam').val());
            $('#modalNamaPeminjam').text($('#nama_peminjam').val());

            // Show modal
            $('#confirmationModal').modal('show');
        });

        // Event listener for confirm submit button click
        $('#confirmSubmitBtn').on('click', function() {
            // Submit form
            $('#loanForm').submit();
        });
    });
</script>
