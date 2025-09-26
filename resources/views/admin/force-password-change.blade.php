<!doctype html>
<html lang="en" data-layout="vertical" data-topbar="light" data-sidebar="dark" data-sidebar-size="lg" data-sidebar-image="none" data-preloader="disable">


<head>

    <meta charset="utf-8" />
    <title>Change Password  | Chhattisgarh Good Governance and Convergence (GGC)</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta content="Premium Multipurpose Admin & Dashboard Template" name="description" />
    <meta content="Themesbrand" name="author" />
    <!-- App favicon -->
    <link rel="shortcut icon" href="{{ asset('admin-assets/images/favicon.ico')}}">

    <!-- Layout config Js -->
    <script src="{{ asset('admin-assets/js/layout.js')}}"></script>
    <!-- Bootstrap Css -->
    <link href="{{ asset('admin-assets/css/bootstrap.min.css')}}" rel="stylesheet" type="text/css" />
    <!-- Icons Css -->
    <link href="{{ asset('admin-assets/css/icons.min.css')}}" rel="stylesheet" type="text/css" />
    <!-- App Css-->
    <link href="{{ asset('admin-assets/css/app.min.css')}}" rel="stylesheet" type="text/css" />
    <!-- custom Css-->
    <link href="{{ asset('admin-assets/css/custom.min.css')}}" rel="stylesheet" type="text/css" />
<style>
.auth-one-bg-position.auth-one-bg {
    /* background-image: url('/admin-assets/images/bg.svg'); */
    background-position: center;
    background-size: cover;
}
.auth-one-bg .bg-overlay {
         background: linear-gradient(90deg, #C700B1 0%, #2B4DFF 100%);
        }
        .btn-primary{
            --vz-btn-bg: #2a29d3;
        }
    </style>
</head>

<body>

    <div class="auth-page-wrapper pt-5">
        <!-- auth page bg -->
        <div class="auth-one-bg-position auth-one-bg" id="auth-particles">
            <div class="bg-overlay"></div>

            <div class="shape">
                <svg xmlns="http://www.w3.org/2000/svg" version="1.1" xmlns:xlink="http://www.w3.org/1999/xlink" viewBox="0 0 1440 120">
                    <path d="M 0,36 C 144,53.6 432,123.2 720,124 C 1008,124.8 1296,56.8 1440,40L1440 140L0 140z"></path>
                </svg>
            </div>
        </div>

        <!-- auth page content -->
        <div class="auth-page-content">
            <div class="container">
                <div class="row">
                    <div class="col-lg-12">
                        <div class="text-center mt-sm-1 mb-2 text-white-50">
                            <div>
                                <a href="/" class="d-inline-block auth-logo">
                                    <img src="{{ asset('admin-assets/images/logo.png')}}" alt="" height="100">
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- end row -->

                <div class="row justify-content-center">
                    <div class="col-md-8 col-lg-6 col-xl-5">
                        <div class="card mt-2">
                            <div class="card-body p-4">
                                <div class="text-center mt-2">
                                    <h5 class="text-primary">Chhattisgarh Good Governance and Convergence (GGC)</h5>
                                    <p class="text-muted">Change Your Password</p>
                                </div>
                                <div class="p-2 mt-1">
                                    <form action="dashboard">

                                        <div class="mb-3">
                                            <label for="oldpassword" class="form-label">Old Password *</label>
                                            <div class="position-relative auth-pass-inputgroup mb-3">
                                                <input type="password" class="form-control pe-5 password-input" placeholder="Enter Old password" id="password-input">
                                                <button class="btn btn-link position-absolute end-0 top-0 text-decoration-none text-muted password-addon" type="button" id="password-addon"><i class="ri-eye-fill align-middle"></i></button>
                                            </div>
                                        </div>
                                        <div class="mb-3">
                                            <label for="password" class="form-label">New Password *</label>
                                            <div class="position-relative auth-pass-inputgroup mb-3">
                                                <input type="password" class="form-control pe-5 password-input" placeholder="Enter New password" id="password-input">
                                                <button class="btn btn-link position-absolute end-0 top-0 text-decoration-none text-muted password-addon" type="button" id="password-addon"><i class="ri-eye-fill align-middle"></i></button>
                                            </div>
                                        </div>

                                        <div class="mb-3">

                                            <label class="form-label" for="password-input">Confirm New Password *</label>
                                            <div class="position-relative auth-pass-inputgroup mb-3">
                                                <input type="password" class="form-control pe-5 password-input" placeholder="Enter Confirm New password" id="password-input">
                                                <button class="btn btn-link position-absolute end-0 top-0 text-decoration-none text-muted password-addon" type="button" id="password-addon"><i class="ri-eye-fill align-middle"></i></button>
                                            </div>
                                        </div>


                                        <div class="mt-4">
                                            <button class="btn btn-primary w-100" type="submit">Change Password</button>
                                        </div>

                                        <h5 style="text-align: center;margin-top: 10px;"><a href="dashboard" style="font-size: 14px;"><i class="bx bx-left-arrow-alt"></i> Back to HomePage</a></h5>

                                    </form>
                                </div>
                            </div>
                            <!-- end card body -->
                        </div>
                        <!-- end card -->

                    </div>
                </div>
                <!-- end row -->
            </div>
            <!-- end container -->
        </div>
        <!-- end auth page content -->

        <!-- footer -->
        <footer class="footer">
            <div class="container">
                <div class="row">
                    <div class="col-lg-12">
                        <div class="text-center">
                            <p class="mb-0 text-muted">&copy;
                                <script>document.write(new Date().getFullYear())</script>   Department of Good Governance and Convergence. <span>Designed, Developed and Hosted by
                                <a target="_blank" title="CHiPS, External Link that opens in a new window" href="https://chips.gov.in/" target="_blank">
                                <strong>CHiPS</strong></a></span>
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </footer>
        <!-- end Footer -->
    </div>
    <!-- end auth-page-wrapper -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <!-- JAVASCRIPT -->
    <script src="{{ asset('admin-assets/libs/bootstrap/js/bootstrap.bundle.min.js')}}"></script>
    <script src="{{ asset('admin-assets/libs/simplebar/simplebar.min.js')}}"></script>
    <script src="{{ asset('admin-assets/libs/node-waves/waves.min.js')}}"></script>
    <script src="{{ asset('admin-assets/libs/feather-icons/feather.min.js')}}"></script>
    <script src="{{ asset('admin-assets/js/pages/plugins/lord-icon-2.1.0.js')}}"></script>
    <script src="{{ asset('admin-assets/js/plugins.js')}}"></script>

    <!-- particles js -->
    <script src="{{ asset('admin-assets/libs/particles.js/particles.js')}}"></script>
    <!-- particles app js -->
    <script src="{{ asset('admin-assets/js/pages/particles.app.js')}}"></script>
    <!-- password-addon init -->
    <script src="{{ asset('admin-assets/js/pages/password-addon.init.js')}}"></script>


    <!-- <script>
        $(document).ready(function(){
            window.history.forward();
            $("#reload-captcha").click(function(){
            fetch('/captcha-image')
            .then(response => response.blob())  // This returns a Blob, not JSON
            .then(blob => {
                var imgUrl = URL.createObjectURL(blob);
                $('#captcha-image').attr('src', imgUrl);
            })
            .catch(error => console.error('Error fetching image:', error));
            });

        });
  </script> -->

  <script>
    $(document).ready(function() {
        window.history.forward();
        $("#reload-captcha").click(function() {
        fetch('/captcha-image')
            .then(response => response.blob())
            .then(blob => {
            var imgUrl = URL.createObjectURL(blob);
            $('#captcha-image').attr('src', imgUrl);
            })
            .catch(error => console.error('Error fetching image:', error));
        });
    });
</script>
</body>

</html>
