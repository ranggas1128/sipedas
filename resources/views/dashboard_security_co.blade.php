<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="">
    <meta name="author" content="">

    <title>Dashboard - SECURITY CHECK OUT</title>

    <link href="{{ asset('css/bootstrap.css') }}" rel="stylesheet">
    <!-- Add custom CSS here -->
    <link href="{{ asset('css/sb-admin.css') }}" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('font-awesome/css/font-awesome.min.css') }}">
    <!-- Page Specific CSS -->
    <link rel="stylesheet" href="http://cdn.oesmith.co.uk/morris-0.4.3.min.css">

    <style>
        .notification {
            position: fixed;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            background-color: #28a745;
            color: #fff;
            padding: 10px 20px;
            border-radius: 5px;
            z-index: 9999;
        }
        .notification.error {
            background-color: #dc3545;
        }
        input[type="number"]::-webkit-inner-spin-button,
        input[type="number"]::-webkit-outer-spin-button {
            -webkit-appearance: none;
            margin: 0;
        }
        input[type="number"] {
            -moz-appearance: textfield;
        }
    </style>
</head>

<body>

<div id="wrapper">
    <!-- Navbar -->
    <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation">
        <!-- Brand and toggle get grouped for better mobile display -->
        <div class="navbar-header">
            <button type="button" class="navbar-toggle" data-toggle="collapse" data-target=".navbar-ex1-collapse">
                <span class="sr-only">Toggle navigation</span>
                <span class="icon-bar"></span>
                <span class="icon-bar"></span>
                <span class="icon-bar"></span>
            </button>
            <a class="navbar-brand" href="index.html">SB Admin</a>
        </div>

        <!-- Collect the nav links, forms, and other content for toggling -->
        <div class="collapse navbar-collapse navbar-ex1-collapse">
            <ul class="nav navbar-nav navbar-right navbar-user">
                <li class="dropdown user-dropdown">
                    <a href="#" class="dropdown-toggle" data-toggle="dropdown">
                        <i class="fa fa-user"></i>
                        {{ Auth::guard('security')->user()->nama ?? 'Guest' }}
                        <b class="caret"></b>
                    </a>
                    <ul class="dropdown-menu">
                        <li>
                            <a href="{{ route('security.logout') }}"
                               onclick="event.preventDefault();
                                         document.getElementById('logout-form').submit();">
                                <i class="fa fa-gear"></i> Logout
                            </a>
                        </li>
                    </ul>
                </li>
                
                <form id="logout-form" action="{{ route('security.logout') }}" method="POST" style="display: none;">
                    @csrf
                </form>
                
            </ul>
        </div><!-- /.navbar-collapse -->
    </nav>

    <!-- Number Input Modal -->
    <div class="modal fade" id="numberModal" tabindex="-1" role="dialog" aria-labelledby="numberModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <form id="npmForm" action="{{ route('check-npm') }}" method="POST">
                    @csrf
                    <div class="modal-header">
                        <h5 class="modal-title" id="numberModalLabel">Check Out - Input Token / NPM</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <input type="number" name="number" id="numberInput" class="form-control" placeholder="NPM" required>
                    </div>
                    <div class="modal-footer">
                        <button type="submit" class="btn btn-primary">Submit</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Readonly Form -->
    <div id="readonlyForm" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="readonlyFormLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="readonlyFormLabel">Check-out</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <form id="submitForm" action="{{ route('validate-out') }}" method="POST">
                        @csrf
                        <div class="form-group">
                            <label for="userPhoto">Foto:</label>
                            <br><img id="userPhoto" class="img-thumbnail" src="#" alt="User Photo" style="max-width:200px; max-height:200px;"></br>
                        </div>
                        <div class="form-group">
                            <label for="nama">Nama Lengkap:</label>
                            <input type="text" class="form-control" id="nama" name="nama" readonly>
                        </div>
                        <div class="form-group">
                            <label for="nama">Role:</label>
                            <input type="text" class="form-control" id="role" name="role" readonly>
                        </div>
                        <div class="form-group">
                            <label for="npm">NPM:</label>
                            <input type="text" class="form-control" id="npm" name="npm" readonly>
                        </div>
                        <div class="form-group">
                            <label for="jurusan">Jurusan:</label>
                            <input type="text" class="form-control" id="jurusan" name="jurusan" readonly>
                        </div>
                        <div class="form-group">
                            <label for="nopol">Nopol:</label>
                            <input type="text" class="form-control" id="nopol" name="nopol" readonly>
                        </div>
                        <div class="form-group">
                            <label for="jenis">Detail:</label>
                            <input type="text" class="form-control" id="jenis" name="jenis" readonly>
                        </div>
                        <div class="form-group">
                            <label for="stts">Status:</label>
                            <input type="text" class="form-control" id="stts" name="stts" readonly>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                    <button id="validateBtn" type="submit" form="submitForm" class="btn btn-primary">Validate</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Page Content -->
    <div id="page-wrapper">
        <div class="container-fluid">
            <div class="row">
                <div class="col-lg-12">
                    <h1 class="page-header">Dashboard <small>Security/Penjaga Keamanan</small></h1>
                    <a href="{{ route('dashboard_security') }}">Check In</a>
                    <br></br>
                    <a href="{{ route('dashboard_security_co') }}">Check Out</a>
                </div>
    
                <!-- Adding space between the links and the Recent Activity panel -->
                <div class="col-lg-12" style="margin-top: 20px;">
                    <div class="panel panel-primary">
                        <div class="panel-heading">
                            <h3 class="panel-title"><i class="fa fa-clock-o"></i> Recent Activity</h3>
                        </div>
                        <div class="list-group">
                            @foreach ($activities as $activity)
                            <a href="#" class="list-group-item">
                                <span class="badge">{{ $activity->created_at->diffForHumans() }}</span>
                                @if ($activity->aktivitas == 'check-in')
                                <i class="fa fa-sign-in"></i> Kendaraan ({{ $activity->nopol }}) check in
                                @elseif ($activity->aktivitas == 'check-out')
                                <i class="fa fa-sign-out"></i> Kendaraan ({{ $activity->nopol }}) check out
                                @endif
                            </a>
                            @endforeach
                        </div>
                    </div>
                </div>
                <!-- /.row -->
            </div>
            <!-- /.container-fluid -->
        </div>
    </div>
    <!-- /#page-wrapper -->
</div>
<!-- /#wrapper -->

<!-- JavaScript -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/js/bootstrap.min.js"></script>

<script>
$(document).ready(function () {
    $('#numberModal').modal('show'); // Show the number input modal when the document is ready

    $('#numberModal').on('shown.bs.modal', function () {
        $('#numberInput').focus(); // Set focus to the number input field
    });

    function showNotification(type, message) {
        var notification = $('<div>').addClass('notification ' + type).text(message);
        $('body').append(notification);
        setTimeout(function () {
            notification.remove();
        }, 3000);
    }

    $('#npmForm').submit(function (event) {
        event.preventDefault();
        var formData = $(this).serialize();

        $.post("{{ route('check-npm') }}", formData)
            .done(function (response) {
                if (response.message === 'VALID') {
                    $('#nama').val(response.data.nama);
                    $('#role').val(response.data.role);
                    $('#npm').val(response.data.npm);
                    $('#jurusan').val(response.data.jurusan);
                    $('#nopol').val(response.data.nopol);
                    $('#stts').val(response.data.stts);
                    $('#jenis').val(response.data.jenis);
                    if (response.data.foto) {
                        var photoUrl = '{{ asset('foto/') }}/' + response.data.foto;
                        $('#userPhoto').attr('src', photoUrl).show();
                    } else {
                        $('#userPhoto').hide();
                    }
                    $('#readonlyForm').modal('show');
                } else if (response.message === 'INVALID') {
                    // Clear input fields if npm is invalid
                    $('#nama').val('');
                    $('#role').val('');
                    $('#npm').val('');
                    $('#jurusan').val('');
                    $('#nopol').val('');
                    $('#stts').val('');
                    $('#jenis').val('');
                    $('#userPhoto').attr('src', '').hide(); // Clear photo src and hide it
                    showNotification('error', 'Error NPM tidak valid');
                }
            })
            .fail(function () {
                // Clear input field if there's an error
                $('#npm').val('');
                showNotification('error', 'Error NPM tidak valid');
            });
    });

    // Tambahkan event handler untuk tombol "Validate"
    $('#validateBtn').click(function () {
        $.post("{{ route('validate-out') }}", $('#submitForm').serialize())
            .done(function (response) {
                if (response.message === 'VALID') {
                    showNotification('success', 'User Checked Out');
                    $('#readonlyForm').modal('hide');
                    window.location.replace("{{ route('security.dashboard.co') }}"); // Redirect to the checkout page
                } else {
                    showNotification('error', response.error ? response.error : 'Failed to update status to check out');
                    $('#readonlyForm').modal('hide');
                    window.location.replace("{{ route('security.dashboard.co') }}"); // Redirect to the checkout page
                }
            })
            .fail(function () {
                showNotification('error', 'Failed to update status to check out');
            });
    });

    // Tambahkan event handler untuk tombol "Close"
    $('#readonlyForm').on('hidden.bs.modal', function () {
        $('#numberInput').val(''); // Kosongkan input setelah modal ditutup
    });
});

</script>

</body>
</html>