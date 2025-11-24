<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="">
    <meta name="author" content="">

    <title>Dashboard - SIPEDAS - ADMIN</title>

    <!-- Bootstrap core CSS -->
    <link href="{{ asset('css/bootstrap.css') }}" rel="stylesheet">
    <!-- Add custom CSS here -->
    <link href="{{ asset('css/sb-admin.css') }}" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('font-awesome/css/font-awesome.min.css') }}">
    <!-- Page Specific CSS -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">

    <link rel="stylesheet" href="http://cdn.oesmith.co.uk/morris-0.4.3.min.css">
    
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
          <a class="navbar-brand" href="{{ route('admin.dashboard') }}">SIPEDAS</a>
        </div>

        <!-- Collect the nav links, forms, and other content for toggling -->
        <div class="collapse navbar-collapse navbar-ex1-collapse">
          <ul class="nav navbar-nav side-nav">
              <li class="active"><a href="{{ route('admin.dashboard') }}"><i class="fa fa-home"></i> HomePage</a></li>
              <li><a href="{{ route('admin.user') }}"><i class="fa fa-user"></i> User</a></li>
              <li><a href="{{ route('admin.kendaraan') }}"><i class="fa fa-motorcycle"></i> Kendaraan</a></li>
              <li><a href="{{ route('admin.security') }}"><i class="fa fa-edit"></i> Security</a></li>
              <li><a href="{{ route('admin.karcis') }}"><i class="fa fa-file"></i> E-karcis</a></li>
              <li><a href="{{ route('admin.logout') }}"><i class="fa fa-sign-out"></i> Logout</a></li>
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
            <h1>Dashboard <small>Admin</small></h1>
            <ol class="breadcrumb">
              <li class="active"><i class="fa fa-dashboard"></i> Dashboard</li>
            </ol>
          
          </div>
        </div><!-- /.row -->

        <div class="row">
          <div class="col-lg-3">
            <div class="panel panel-info panel-equal">
              <div class="panel-heading">
                <div class="row">
                  <div class="col-xs-6">
                    <i class="fa fa-user fa-5x"></i>
                  </div>
                  <div class="col-xs-6 text-right">
                    <p class="announcement-heading">{{ $totalUsers }}</p>
                    <p class="announcement-text">Jumlah User</p>
                  </div>
                </div>
              </div>
              <a href="{{ route('admin.user') }}">
                <div class="panel-footer announcement-bottom">
                  <div class="row">
                    <div class="col-xs-6">
                      Lihat List User
                    </div>
                    <div class="col-xs-6 text-right">
                      <i class="fa fa-arrow-circle-right"></i>
                    </div>
                  </div>
                </div>
              </a>
            </div>
          </div>
          <div class="col-lg-3">
            <div class="panel panel-warning panel-equal" >
              <div class="panel-heading">
                <div class="row">
                  <div class="col-xs-6">
                    <i class="fa fa-file fa-5x"></i>
                  </div>
                  <div class="col-xs-6 text-right">
                    <p class="announcement-heading">{{ $totalKarcis }}</p>
                    <p class="announcement-text">E-Karcis Tercatat</p>
                  </div>
                </div>
              </div>
              <a href="{{ route('admin.karcis') }}">
                <div class="panel-footer announcement-bottom">
                  <div class="row">
                    <div class="col-xs-6">
                      Lihat List Karcis
                    </div>
                    <div class="col-xs-6 text-right">
                      <i class="fa fa-arrow-circle-right"></i>
                    </div>
                  </div>
                </div>
              </a>
            </div>
          </div>
          <div class="col-lg-3">
            <div class="panel panel-danger panel-equal">
              <div class="panel-heading">
                <div class="row">
                  <div class="col-xs-6">
                    <i class="fa fa-user fa-5x"></i>
                  </div>
                  <div class="col-xs-6 text-right">
                    <p class="announcement-heading">{{ $totalSecurity }}</p>
                    <p class="announcement-text">Jumlah Petugas Keamanan</p>
                  </div>
                </div>
              </div>
              <a href="{{ route('admin.security') }}">
                <div class="panel-footer announcement-bottom">
                  <div class="row">
                    <div class="col-xs-6">
                      Lihat List Security
                    </div>
                    <div class="col-xs-6 text-right">
                      <i class="fa fa-arrow-circle-right"></i>
                    </div>
                  </div>
                </div>
              </a>
            </div>
          </div>
          <div class="col-lg-3">
            <div class="panel panel-success panel-equal" >
              <div class="panel-heading">
                <div class="row">
                  <div class="col-xs-6">
                    <i class="fa fa-motorcycle fa-5x"></i>
                  </div>
                  <div class="col-xs-6 text-right">
                    <p class="announcement-heading">{{ $totalKendaraan }}</p>
                    <a href="{{ route('admin.kendaraan.checkin') }}" class="announcement-text">Kendaraan di Area Kampus Saat ini</a>
                </div>
                
                </div>
              </div>
              <a href="{{ route('admin.kendaraan') }}">
                <div class="panel-footer announcement-bottom">
                  <div class="row">
                    <div class="col-xs-6">
                      Lihat List Kendaraan
                    </div>
                    <div class="col-xs-6 text-right">
                      <i class="fa fa-arrow-circle-right"></i>
                    </div>
                  </div>
                </div>
              </a>
            </div>
          </div>
        </div><!-- /.row -->
        <div class="col-lg-12">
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
        
        
        

      </div><!-- /#page-wrapper -->

    </div><!-- /#wrapper -->

    <!-- JavaScript -->
<script src="js/jquery-1.10.2.js"></script>
<script src="js/bootstrap.js"></script> <!-- Include Bootstrap JavaScript file -->

<!-- Page Specific Plugins -->
<script src="http://cdnjs.cloudflare.com/ajax/libs/raphael/2.1.0/raphael-min.js"></script>
<script src="http://cdn.oesmith.co.uk/morris-0.4.3.min.js"></script>
<script src="js/morris/chart-data-morris.js"></script>
<script src="js/tablesorter/jquery.tablesorter.js"></script>
<script src="js/tablesorter/tables.js"></script>

<!-- Initialize dropdown -->
<script>
    // Ensure the DOM is ready before executing JavaScript
    $(document).ready(function() {
        // Initialize Bootstrap dropdown
        $('.dropdown-toggle').dropdown();
    });
</script>

  </body>
</html>
