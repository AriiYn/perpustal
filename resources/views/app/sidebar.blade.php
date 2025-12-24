<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>Dashboard Admin | {{ config('app.name') }}</title>
    <meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport">

    <!-- Include CSS files -->
    <link rel="stylesheet" href="{{ asset('assets/bower_components/bootstrap/dist/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/bower_components/font-awesome/css/font-awesome.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/bower_components/Ionicons/css/ionicons.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/bower_components/bootstrap-datepicker/dist/css/bootstrap-datepicker.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/dist/css/AdminLTE.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/dist/css/skins/_all-skins.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/plugins/bootstrap-wysihtml5/bootstrap3-wysihtml5.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/bower_components/datatables.net-bs/css/dataTables.bootstrap.min.css') }}">
    <link rel="icon" href="{{ asset('assets/dist/img/logo_app.png') }}">
    <link rel="stylesheet" href="{{ asset('assets/dist/css/custom.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/dist/css/toastr.min.css') }}">
    <style>
        .theme-loader {
            height: 100%;
            width: 100%;
            background-color: #fff;
            position: fixed;
            z-index: 999999;
            top: 0;
        }

        .theme-loader .ball-scale {
            left: 50%;
            top: 50%;
            position: absolute;
            height: 50px;
            width: 50px;
            margin: -25px 0 0 -25px;
        }

        .theme-loader .ball-scale .contain {
            height: 100%;
            width: 100%;
        }

        .theme-loader .ball-scale .contain .ring {
            display: none;
        }

        .theme-loader .ball-scale .contain .ring:first-child {
            display: block;
            height: 100%;
            width: 100%;
            border-radius: 50%;
            padding: 10px;
            border: 3px solid transparent;
            border-left-color: #2b99f2;
            border-right-color: #2b99f2;
            -webkit-animation: round-rotate 1.5s ease-in-out infinite;
            animation: round-rotate 1.5s ease-in-out infinite;
        }

        .theme-loader .ball-scale .contain .ring:first-child .frame {
            height: 100%;
            width: 100%;
            border-radius: 50%;
            border: 3px solid transparent;
            border-left-color: #65a6db;
            border-right-color: #65a6db;
            -webkit-animation: round-rotate 1.5s ease-in-out infinite;
            animation: round-rotate 1.5s ease-in-out infinite;
        }

        @-webkit-keyframes round-rotate {
            100% {
                -webkit-transform: rotate(360deg);
                transform: rotate(360deg);
            }
        }

        @keyframes round-rotate {
            100% {
                -webkit-transform: rotate(360deg);
                transform: rotate(360deg);
            }
        }
    </style>
</head>

<body class="hold-transition skin-blue sidebar-mini" style="font-family: 'Quicksand', sans-serif">
    <!-- Pre-loader end -->
    <div class="wrapper">
        <header class="main-header">
            <!-- Logo -->
            <a href="{{ route('admin.dashboard') }}" class="logo" style="font-family: 'Quicksand', sans-serif">
                <!-- mini logo for sidebar mini 50x50 pixels -->
                <span class="logo-mini"><i class="fa fa-book"></i></span>
                <!-- logo for regular state and mobile devices -->
                <span class="logo-lg"><b>Perpustal</b> <i class="fa fa-book"></i></span>
            </a>
            <!-- Header Navbar: style can be found in header.less -->
            <nav class="navbar navbar-static-top">
                <!-- Sidebar toggle button-->
                <a href="{{ asset('assets/#') }}" class="sidebar-toggle" data-toggle="push-menu" role="button">
                    <span class="sr-only">Toggle navigation</span>
                </a>

                <div class="navbar-custom-menu">
                    <ul class="nav navbar-nav">
                        <!-- User Account: style can be found in dropdown.less -->
                        <li class="dropdown user user-menu">
                            <a href="#" class="dropdown-toggle" data-toggle="dropdown">
                                <img src="{{ asset('assets/dist/img/avatar5.png') }}" class="user-image" alt="User Image">
                                <span class="hidden-xs">
                                    @if (Auth::check()){{ Auth::user()->name }}@endif
                                </span>
                            </a>
                            <ul class="dropdown-menu">
                                <!-- User image -->
                                <li class="user-header">
                                    <img src="{{ asset('assets/dist/img/avatar5.png') }}" class="img-circle" alt="User Image">
                                    <p>
                                        <!-- -->
                                        @if (Auth::check()){{ Auth::user()->name }}@endif
                                        <small>Tanggal Bergabung: @if (Auth::check()){{ Auth::user()->created_at->format('d-m-Y') }}@endif</small>
                                        <small>Terakhir Login: @if (Auth::check()){{ \Carbon\Carbon::parse(Auth::user()->terakhir_login)->format('d-m-Y H:i:s') }}@endif</small>
                                    </p>
                                </li>
                                <!-- Menu Footer-->
                                <li class="user-footer">
                                    <a href="#Logout" data-toggle="modal" data-target="#modalLogoutConfirm" class="btn btn-default btn-flat">Keluar</a>
                                </li>
                            </ul>
                        </li>
                    </ul>
                </div>
            </nav>
        </header>
        
        <aside class="main-sidebar">
            <!-- sidebar: style can be found in sidebar.less -->
            <section class="sidebar">
                <!-- Sidebar user panel -->
                <div class="user-panel">
                    <div class="pull-left image">
                        <img src="{{ asset('assets/dist/img/avatar5.png') }}" class="img-circle" alt="User Image">
                    </div>
                    <div class="pull-left info">
                        <h4>@if (Auth::check()){{ Auth::user()->name }}@endif</h4>
                    </div>
                </div>
                <!-- sidebar menu: : style can be found in sidebar.less -->
                <ul class="sidebar-menu" data-widget="tree">
                    <li class="header">MAIN MENU</li>
                    <li><a href="{{ route('admin.dashboard') }}"><i class="fa fa-home"></i> <span>Dashboard</span></a></li>
                    <li class="treeview">
                        <a href="#">
                            <i class="fa fa-folder"></i>
                            <span>Master Data</span>
                            <span class="pull-right-container">
                                <i class="fa fa-angle-left pull-right"></i>
                            </span>
                        </a>
                        <ul class="treeview-menu">
                            <li><a href="{{ route('admin.member') }}"><i class="fa fa-circle-o"></i> Data Member</a></li>
                            <li><a href="{{ route('admin.penerbit') }}"><i class="fa fa-circle-o"></i> Data Penerbit</a></li>
                            <li><a href="{{ route('admin.administrator') }}"><i class="fa fa-circle-o"></i> Data Admin</a></li>
                        </ul>
                    </li>
                    <li class="treeview">
                        <a href="#">
                            <i class="fa fa-book"></i>
                            <span>Katalog Buku</span>
                            <span class="pull-right-container">
                                <i class="fa fa-angle-left pull-right"></i>
                            </span>
                        </a>
                        <ul class="treeview-menu">
                            <li><a href="{{ route('admin.buku') }}"><i class="fa fa-circle-o"></i> Data Buku</a></li>
                            <li><a href="{{ route('admin.kategori') }}"><i class="fa fa-circle-o"></i> Kategori Buku</a></li>
                        </ul>
                    </li>
                    <li><a href="{{ route('admin.laporan') }}"><i class="fa fa-book"></i> <span>Laporan Perpustakaan</span></a></li>
                    <li><a href="{{ route('admin.peminjaman') }}"><i class="fa fa-book"></i> <span>Data Peminjaman</span></a></li>
                    <li class="header">LAIN LAIN</li>
                    <li><a href="{{ route('admin.contact') }}"><i class="fa fa-info"></i> <span>Identitas Applikasi</span></a></li>
                    <li><a href="{{ route('admin.history') }}"><i class="fa fa-history"></i> <span>Log Activity</span></a></li>
                    <li class="header">LANJUTAN</li>
                    <li><a href="#Logout" data-toggle="modal" data-target="#modalLogoutConfirm"><i class="fa fa-sign-out"></i> <span>Keluar</span></a></li>
                </ul>
            </section>
            <!-- /.sidebar -->
        </aside>
        @yield('content')
    </div>

    <div class="modal fade" id="modalLogoutConfirm">
        <div class="modal-dialog">
            <div class="modal-content" style="border-radius: 5px;">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span></button>
                    <h4 class="modal-title" style="font-family: 'Quicksand', sans-serif; font-weight: bold;">Peringatan</h4>
                </div>
                <div class="modal-body">
                    <span>Apa anda yakin ingin keluar dari Applikasi ? <br>
                        Anda harus login kembali jika ingin masuk Applikasi Perpustakaan</span>
                </div>
                <div class="modal-footer">
                    <button type="button" data-dismiss="modal" class="btn btn-danger">Batal</button>
                    <form class="btn" method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="btn btn-primary">Logout</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <script>
        var refreshId = setInterval(function() {
            $('#jumlahPesan').load('./pages/function/Pesan.php?aksi=jumlahPesan');
        }, 500);
    </script>

    <!-- Include JS files -->
    <script src="{{ asset('assets/bower_components/jquery/dist/jquery.min.js') }}"></script>
    <script src="{{ asset('assets/bower_components/jquery-ui/jquery-ui.min.js') }}"></script>
    <!-- Resolve conflict in jQuery UI tooltip with Bootstrap tooltip -->
    <script>
        $.widget.bridge('uibutton', $.ui.button);
    </script>
    <script src="{{ asset('assets/bower_components/bootstrap/dist/js/bootstrap.min.js') }}"></script>
    <script src="{{ asset('assets/plugins/bootstrap-wysihtml5/bootstrap3-wysihtml5.all.min.js') }}"></script>
    <script src="{{ asset('assets/bower_components/jquery-slimscroll/jquery.slimscroll.min.js') }}"></script>
    <script src="{{ asset('assets/bower_components/fastclick/lib/fastclick.js') }}"></script>
    <script src="{{ asset('assets/dist/js/adminlte.min.js') }}"></script>
    <script src="{{ asset('assets/dist/js/toastr.min.js') }}"></script>
    <script src="{{ asset('assets/json/lottie-player.js') }}"></script>
    <script>
        $(document).ready(function() {
            setTimeout(function() {
                $('.theme-loader').fadeOut('slow', function() {
                    $(this).remove();
                });
            }, 1500);
        });
    </script>
    <script src="{{ asset('assets/bower_components/datatables.net/js/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('assets/bower_components/datatables.net-bs/js/dataTables.bootstrap.min.js') }}"></script>
    <script>
        $(document).ready(function() {
            setTimeout(function() {
                $('.theme-loader').fadeOut('slow', function() {
                    $(this).remove();
                });
            }, 1500);
        });
    </script>
    <!-- -->
    <script>
        $(document).ready(function() {
            $('#example1').DataTable();
            $('#example2').DataTable();
        });
    </script>
    <script type="text/javascript">
        $(document).ready(function() {
            var url = window.location.href.substr(window.location.href.lastIndexOf("/") + 1);
            $('.treeview-menu li').removeClass('active');
            $('[href$="' + url + '"]').parent().addClass("active");
            $('.treeview').removeClass('menu-open active');
            $('[href$="' + url + '"]').closest('li.treeview').addClass("menu-open active");
        });
    </script>
    <script src="{ asset('assets/bower_components/bootstrap-datepicker/dist/js/bootstrap-datepicker.min.js') }}"></script>
    <script>
        $(function() {
            //Date picker
            $('#datepicker').datepicker({
                autoclose: true
            })
            $('#datepicker1').datepicker({
                autoclose: true
            })
        })
    </script>
</body>

</html>
