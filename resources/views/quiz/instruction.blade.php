<!DOCTYPE html>
<html lang="en" data-layout="topnav">
    <head>
        <meta charset="utf-8" />
        <title>Horizontal Layout | Adminto - Responsive Bootstrap 5 Admin Dashboard</title>
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <meta content="A fully featured admin theme which can be used to build CRM, CMS, etc." name="description" />
        <meta content="Coderthemes" name="author" />
        <!-- App favicon -->
        <link rel="shortcut icon" href="{{asset('assets1/images/favicon.ico')}}">
        <!-- Vector Maps css -->
        <link href="{{asset('assets1/vendor/jsvectormap/jsvectormap.min.css')}}" rel="stylesheet" type="text/css">
        <!-- Theme Config Js -->
        <script src="{{asset('assets1/js/config.js')}}"></script>
        <!-- Vendor css -->
        <link href="{{asset('assets1/css/vendor.min.css')}}" rel="stylesheet" type="text/css" />
        <!-- App css -->
        <link href="{{asset('assets1/css/app.min.css')}}" rel="stylesheet" type="text/css" id="app-style" />
        <!-- Icons css -->
        <link href="{{asset('assets1/css/icons.min.css')}}" rel="stylesheet" type="text/css" />
    </head>
    <body>
        <!-- Begin page -->
        <div class="wrapper">
            <!-- Topbar Start -->
            <header class="app-topbar" id="header" style="background-color:#fff; box-shadow: 0px 0px 15px #ccc;">
                <div class="page-container topbar-menu">
                    <div class="d-flex align-items-center gap-2">
                        <!-- Brand Logo -->
                        <a href="index.html" class="logo">                            
                            <span class="logo-dark">
                                <span class=""><img src="{{asset('assets1/images/logo-dark.png')}}" alt="dark logo"></span>
                            </span>
                        </a>
                        <!-- Horizontal Menu Toggle Button -->
                        <!-- <button class="topnav-toggle-button px-2" data-bs-toggle="collapse" data-bs-target="#topnav-menu-content">
                            <i class="ri-menu-5-line fs-24"></i>
                        </button> -->
                        <!-- Topbar Page Title -->
                        <div class="topbar-item d-none d-md-flex px-2">                            
                            <div>
                                <h4 class="page-title fs-20 fw-semibold mb-0">Online Assessment</h4>
                            </div>                  
                        </div>
                    </div>
                    <div class="d-flex align-items-center gap-2">                                                                         
                        <!-- User Dropdown -->
                        <div class="topbar-item nav-user">
                            <div class="dropdown">
                                <a class="topbar-link dropdown-toggle drop-arrow-none px-2" data-bs-toggle="dropdown"
                                    data-bs-offset="0,25" type="button" aria-haspopup="false" aria-expanded="false">
                                    <img src="{{asset('assets1/images/users/avatar-1.jpg')}}" width="32" class="rounded-circle me-lg-2 d-flex"
                                        alt="user-image">
                                    <span class="d-lg-flex flex-column gap-1 d-none">
                                        <h5 class="my-0">Nowak Helme</h5>
                                    </span>
                                    <i class="ri-arrow-down-s-line d-none d-lg-block align-middle ms-1"></i>
                                </a>
                                <div class="dropdown-menu dropdown-menu-end">
                                    <!-- item-->
                                    <div class="dropdown-header noti-title">
                                        <h6 class="text-overflow m-0">Welcome !</h6>
                                    </div>                         
                                    <!-- item-->
                                    <a href="javascript:void(0);" class="dropdown-item active fw-semibold text-danger">
                                        <i class="ri-logout-box-line me-1 fs-16 align-middle"></i>
                                        <span class="align-middle">Sign Out</span>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </header>
            <!-- Topbar End -->       
            <!-- ============================================================== -->
            <!-- Start Page Content here -->
            <!-- ============================================================== -->
            <div class="page-content">
                <div class="page-container">
                    <div class="row mt-4 mb-2" style="background-color:#eee;margin-left:3px; margin-right:3px;">
                        @foreach($instruction as $data)
                            <div class="col-xl-12">
                                <p>Category: <Span>{{$data->category_name}}</span></p>
                                <p>Training Module Name: <Span>{{$data->subcategory_name}}</span></p>
                            </div>
                        @endforeach
                    </div>
                    <div class="row">
                        <div class="col-xl-12">
                            <div class="card">
                                <div class="card-header border-bottom border-dashed d-flex align-items-center">
                                    <h4 class="header-title">Assessment Instruction</h4>
                                </div>
                                @foreach($instruction as $data)
                                <div class="card-body py-0 mb-3" data-simplebar style="max-height: 480px;">
                                    
                                    {!! $data->instruction_text !!}
                                </div>
                               @endforeach
                            </div> <!-- end card-->
                        </div> <!-- end col -->
                    </div> <!-- end row -->
                   
                </div> <!-- container -->
                <!-- Footer Start -->
                <footer class="footer" style="background-color:#fff;">
                    <div class="page-container">
                        <div class="row">
                            <div class="col-md-6 text-center text-md-start">
                                <script>document.write(new Date().getFullYear())</script> © Adminto - By <span class="fw-bold text-decoration-underline text-uppercase text-reset fs-12">Coderthemes</span>
                            </div>                            
                        </div>
                    </div>
                </footer>
                <!-- end Footer -->
            </div>
            <!-- ============================================================== -->
            <!-- End Page content -->
            <!-- ============================================================== -->
        </div>
        <!-- END wrapper -->        
        <!-- Vendor js -->
        <script src="{{asset('assets1/js/vendor.min.js')}}"></script>
        <!-- App js -->
        <script src="{{asset('assets1/js/app.js')}}"></script>
        <!-- Apex Chart js -->
        <script src="{{asset('assets1/vendor/apexcharts/apexcharts.min.js')}}"></script>
        <!-- Projects Analytics Dashboard App js -->
        <script src="{{asset('assets1/js/pages/dashboard.js')}}"></script>
    </body>
</html>