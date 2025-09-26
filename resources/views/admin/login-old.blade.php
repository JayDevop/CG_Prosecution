<!doctype html>
<html lang="en" data-layout="vertical" data-topbar="light" data-sidebar="dark" data-sidebar-size="lg"
    data-sidebar-image="none" data-preloader="disable">


<head>

    <meta charset="utf-8" />
    <title>Login | Chhattisgarh Government</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta content="Premium Multipurpose Admin & Dashboard Template" name="description" />
    <meta content="Themesbrand" name="author" />
    <!-- App favicon -->
    <link rel="shortcut icon" href="{{ asset('admin-assets/images/favicon.ico') }}">

    <!-- Layout config Js -->
    <script src="{{ asset('admin-assets/js/layout.js') }}"></script>
    <!-- Bootstrap Css -->
    <link href="{{ asset('admin-assets/css/bootstrap.min.css') }}" rel="stylesheet" type="text/css" />
    <!-- Icons Css -->
    <link href="{{ asset('admin-assets/css/icons.min.css') }}" rel="stylesheet" type="text/css" />
    <!-- App Css-->
    <link href="{{ asset('admin-assets/css/app.min.css') }}" rel="stylesheet" type="text/css" />
    <!-- custom Css-->
    <link href="{{ asset('admin-assets/css/custom.min.css') }}" rel="stylesheet" type="text/css" />

    <style>
        .auth-one-bg-position.auth-one-bg {
            background-image: url({{ asset('admin-assets/images/orange-bg.webp') }});
            background-position: center;
            background-size: cover;
        }

        .btn-primary {
            --vz-btn-bg: #b01e22;
        }
        .btn-back {
            --vz-btn-bg: #343c4d;
            color: #ffffff;
        }


        .auth-one-bg .bg-overlay {
            background: -webkit-gradient(linear, left top, right top, from(#364574), to(#405189));
            background: transparent !important;
            opacity: 1 !important;
        }
    </style>
</head>

<body>

    <div class="auth-page-wrapper pt-5">
        <!-- auth page bg -->
        <div class="auth-one-bg-position auth-one-bg" id="auth-particles">
            <div class="bg-overlay"></div>

            <div class="shape">
                <svg xmlns="http://www.w3.org/2000/svg" version="1.1" xmlns:xlink="http://www.w3.org/1999/xlink"
                    viewBox="0 0 1440 120">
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
                                    <img src="{{ asset('admin-assets/images/logo.png') }}" alt=""
                                        height="100">
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- end row -->

                <div class="row justify-content-center">
                    <div class="col-md-8 col-lg-6 col-xl-6">
                        <div class="card mt-2">
                            <div class="card-body p-4">
                                <div class="text-center ">
                                    <!-- Home Link -->
                                    <a title="Home" href="{{ route('public.home') }}" class="text-primary mt-2 pr-3"
                                        style="font-size: 14px; text-decoration: none;">
                                        <i class="ri-home-4-fill fs-1"></i>
                                    </a>

                                    <!-- Main Content -->
                                    <h5 class="text-primary">Prosecution Department,Chhattisgarh  Government</h5>
                                    <p class="text-muted">Sign in to continue</p>
                                </div>
                                <div class="p-2 mt-1">
                                    <form id="loginForm" action="{{ route('auth.loginSubmit') }}" method="post"
                                        autocomplete="off">
                                        @csrf

                                        @if (session('error_message'))
                                            <div class="alert alert-danger">
                                                {{ session('error_message') }}
                                            </div>
                                        @endif

                                        @if ($errors->any())
                                            <div class="alert alert-danger">
                                                <ul>
                                                    @foreach ($errors->all() as $error)
                                                        <li>{{ $error }}</li>
                                                    @endforeach
                                                </ul>
                                            </div>
                                        @endif

                                        <!-- Username -->
                                        <div class="mb-3 form-group">
                                            <label for="txtUser" class="form-label">Username / Email</label>
                                            <input autocomplete="off" type="text" class="form-control" id="txtUser"
                                                name="username" placeholder="Enter Username / Email"
                                                value="{{ old('username') }}">
                                            <span class="error text-danger small"></span>
                                        </div>

                                        <!-- Password -->
                                        <div class="mb-3 form-group">
                                            <label class="form-label" for="txtPass">Password</label>
                                            <div class="position-relative auth-pass-inputgroup">
                                                <input autocomplete="off" type="password"
                                                    class="form-control pe-5 password-input" id="txtPass"
                                                    placeholder="Enter Password" name="password">
                                                <button
                                                    class="btn btn-link position-absolute end-0 top-0 text-decoration-none text-muted password-addon"
                                                    type="button" id="password-addon">
                                                    <i class="ri-eye-fill align-middle"></i>
                                                </button>
                                            </div>
                                            <span class="error text-danger small"></span>
                                        </div>

                                        <!-- Hidden Salt Input -->
                                        <input type="hidden" name="salt" id="hiddenSalt">

                                        <!-- CAPTCHA -->
                                        <div class="mb-3 d-flex justify-content-between align-items-center form-group">
                                            <div>
                                                <img src="{{ url('/captcha-image') }}" alt="captcha"
                                                    id="captcha-image">

                                            </div>
                                            <div>
                                                <button type="button" class="btn btn-sm btn-outline-secondary ms-2"
                                                    id="reload-captcha">
                                                    <i class="ri-restart-line"></i>
                                                </button>
                                            </div>
                                            <div>
                                                <input type="text" id="txtCaptcha" name="txtCaptcha"
                                                    class="form-control @error('txtCaptcha') is-invalid @enderror"
                                                    placeholder="Enter CAPTCHA" maxlength="6">
                                                <span class="error text-danger small"></span>
                                                @error('txtCaptcha')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>
                                        </div>

                                        <!-- Submit Button -->
                                        <div class="mt-4">
                                           <center> <button class="btn btn-primary" id="btnLogin" type="button">Sign In</button>
                                            <a href="{{ url('/') }}" class="btn btn-back">Back To Home Page</a></center>
                                        </div>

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
                                <script>
                                    document.write(new Date().getFullYear())
                                </script> Department of Good Governance and Convergence. <span>Designed,
                                    Developed and Hosted by
                                    <a target="_blank" title="CHiPS, External Link that opens in a new window"
                                        href="https://chips.gov.in/" target="_blank">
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
    <!-- JAVASCRIPT -->
    <script src="{{ asset('admin-assets/js/jquery-3.6.0.min.js') }}"></script>
    <script src="{{ asset('admin-assets/libs/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('admin-assets/libs/simplebar/simplebar.min.js') }}"></script>
    <script src="{{ asset('admin-assets/libs/node-waves/waves.min.js') }}"></script>
    <script src="{{ asset('admin-assets/libs/feather-icons/feather.min.js') }}"></script>
    <script src="{{ asset('admin-assets/js/pages/plugins/lord-icon-2.1.0.js') }}"></script>
    <script src="{{ asset('admin-assets/js/plugins.js') }}"></script>

    <!-- particles js -->
    <script src="{{ asset('admin-assets/libs/particles.js/particles.js') }}"></script>
    <!-- particles app js -->
    <script src="{{ asset('admin-assets/js/pages/particles.app.js') }}"></script>
    <!-- password-addon init -->
    <script src="{{ asset('admin-assets/js/pages/password-addon.init.js') }}"></script>
    <script src="{{ asset('admin-assets/js/sha512.js') }}"></script>

    <!-- <script>
        $(document).ready(function() {
            window.history.forward();
            $("#reload-captcha").click(function() {
                fetch('/captcha-image')
                    .then(response => response.blob()) // This returns a Blob, not JSON
                    .then(blob => {
                        var imgUrl = URL.createObjectURL(blob);
                        $('#captcha-image').attr('src', imgUrl);
                    })
                    .catch(error => console.error('Error fetching image:', error));
            });

        });
    </script> -->



    <script>
        document.getElementById("txtUser").addEventListener("blur", function() {
            const val = this.value.trim();
            const errorSpan = this.nextElementSibling;
            const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

            // Only validate as email if "@" is present
            if (val.includes('@')) {
                if (emailRegex.test(val)) {
                    errorSpan.textContent = ""; // Valid email
                } else {
                    errorSpan.textContent = "Invalid email format.";
                }
            } else {
                // Assuming user_code format doesn't require validation here
                errorSpan.textContent = ""; // Clear any previous error
            }
        });

        function generateSalt(length = 6) {
            const characters = 'ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghjkmnpqrstuvwxyz123456789';
            let salt = '';
            for (let i = 0; i < length; i++) {
                salt += characters.charAt(Math.floor(Math.random() * characters.length));
            }
            return salt;
        }

        function captchaCall() {
            fetch('/captcha-image')
                .then(response => response.blob())
                .then(blob => {
                    var imgUrl = URL.createObjectURL(blob);
                    $('#captcha-image').attr('src', imgUrl);
                })
                .catch(error => console.error('Error fetching image:', error));
        }

        $(document).ready(function() {
            window.history.forward();

            $("#reload-captcha").click(function() {
                captchaCall();
            });

            $("#btnLogin").click(function(e) {
                e.preventDefault(); // prevent normal submit

                $('.is-invalid').removeClass('is-invalid');
                $('span.error').text('');

                let username = $('#txtUser').val().trim();
                let password = $('#txtPass').val().trim();
                let captcha = $('#txtCaptcha').val().trim();
                let isValid = true;

                // Validate Username
                if (!username) {
                    $('#txtUser').addClass('is-invalid');
                    $('#txtUser').closest('.form-group').find('span.error').text('Username is required.');
                    isValid = false;
                }

                // Validate Password
                if (!password) {
                    $('#txtPass').addClass('is-invalid');
                    $('#txtPass').closest('.form-group').find('span.error').text('Password is required.');
                    isValid = false;
                }

                // Validate CAPTCHA
                if (!captcha) {
                    $('#txtCaptcha').addClass('is-invalid');
                    $('#txtCaptcha').closest('.form-group').find('span.error').text('CAPTCHA is required.');
                    captchaCall();
                    isValid = false;
                }

                if (!isValid) return; // stop submit if invalid

                // Generate Salt + Secure Password
                let encryptionKey = generateSalt(6);
                let securePsw = encryptionKey + password + encryptionKey;

                let shaObj = new jsSHA("SHA-512", "TEXT");
                shaObj.update(securePsw);
                let hash = shaObj.getHash("HEX");

                $('#hiddenSalt').val(encryptionKey); // put salt into hidden field
                $('#txtPass').val(hash); // replace password field with hashed password

                $("#loginForm").submit(); // submit the form

                $('#txtPass').val(''); // clear visible password
            });
        });
    </script>
</body>

</html>
