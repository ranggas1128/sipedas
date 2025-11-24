<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="">
    <meta name="author" content="">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Dashboard - SECURITY CHECK IN</title>

    <link href="{{ asset('css/bootstrap.css') }}" rel="stylesheet">
    <!-- Add custom CSS here -->
    <link href="{{ asset('css/sb-admin.css') }}" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('font-awesome/css/font-awesome.min.css') }}">
    <!-- Page Specific CSS -->
    <link rel="stylesheet" href="http://cdn.oesmith.co.uk/morris-0.4.3.min.css">

    <style>
        input[type="number"]::-webkit-inner-spin-button,
        input[type="number"]::-webkit-outer-spin-button {
            -webkit-appearance: none;
            margin: 0;
        }
        input[type="number"] {
            -moz-appearance: textfield;
        }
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
            <a class="navbar-brand" href="index.html">SIPEDAS</a>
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
            <form action="/validate-npm" method="POST">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title" id="numberModalLabel">Check In - Input Token / NPM</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <input type="number" name="npm" id="numberInput" class="form-control" placeholder="NPM" required>
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-primary">Submit</button>
                </div>
            </form>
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
    // Show the modal when the document is ready
    $('#numberModal').modal('show');

    // Focus on the input field when the modal is shown
    $('#numberModal').on('shown.bs.modal', function () {
        $('#numberInput').focus();
    });

    // Function to show notifications
    function showNotification(type, message) {
        var notification = $('<div>').addClass('notification ' + type).text(message);
        $('body').append(notification);
        setTimeout(function () {
            notification.remove();
        }, 3000);
    }

    // Handle the form submission
    $('form').submit(function (event) {
        event.preventDefault(); // Prevent the default form submission

        // Retrieve the CSRF token from the meta tag
        var csrfToken = $('meta[name="csrf-token"]').attr('content');
        
        // Serialize the form data
        var formData = $(this).serialize();
        
        // Append the CSRF token to the form data
        formData += '&_token=' + encodeURIComponent(csrfToken);

        // Send the POST request to the server
        $.post('/validate-npm', formData)
            .done(function (response) {
                console.log("Response:", response); // Log server response
                if (response.message === 'VALID') {
                    showNotification('success', 'NPM is valid. User checked in.');
                    // Clear the input field after processing
                    $('#numberInput').val('');
                    // Focus on the input field again
                    $('#numberInput').focus();
                } else if (response.message === 'INVALID') {
                    showNotification('error', 'NPM is invalid.');
                    $('#numberInput').val('');
                    // Focus on the input field again
                    $('#numberInput').focus();
                } else {
                    showNotification('error', 'Error While Processing.');
                }
            })
            .fail(function (jqXHR, textStatus, errorThrown) {
                console.error("Error Response:", textStatus, errorThrown); // Debugging error response
                showNotification('error', 'Error PROCESSING');
            });
    });
});

</script>
</body>
</html>
