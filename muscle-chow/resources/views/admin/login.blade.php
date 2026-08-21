<!DOCTYPE html>
<html
    lang="en"
    class="light-style customizer-hide"
    dir="ltr"
    data-theme="theme-default"
    data-assets-path="{{ asset('sneatassets/assets') }}/"
    data-template="vertical-menu-template-free">

<head>
    <meta charset="utf-8" />
    <meta name="viewport"
        content="width=device-width, initial-scale=1.0, user-scalable=no, minimum-scale=1.0, maximum-scale=1.0" />

    <title>Muscle Chow | Admin Login</title>

    <link rel="icon" type="image/x-icon" href="{{ asset('sneatassets/assets/img/logo.png') }}" />

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />

    <link href="https://fonts.googleapis.com/css2?family=Public+Sans:wght@300;400;500;600;700&display=swap"
        rel="stylesheet" />

    <!-- CSS -->
    <link rel="stylesheet" href="{{ asset('sneatassets/assets/vendor/fonts/boxicons.css') }}">
    <link rel="stylesheet" href="{{ asset('sneatassets/assets/vendor/css/core.css') }}">
    <link rel="stylesheet" href="{{ asset('sneatassets/assets/vendor/css/theme-default.css') }}">
    <link rel="stylesheet" href="{{ asset('sneatassets/assets/css/demo.css') }}">
    <link rel="stylesheet"
        href="{{ asset('sneatassets/assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.css') }}">
    <link rel="stylesheet"
        href="{{ asset('sneatassets/assets/vendor/css/pages/page-auth.css') }}">

    <script src="{{ asset('sneatassets/assets/vendor/js/helpers.js') }}"></script>
    <script src="{{ asset('sneatassets/assets/js/config.js') }}"></script>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <meta name="csrf-token" content="{{ csrf_token() }}">

    <style>
        .bs-toast {
            position: absolute;
            top: 20%;
            left: 50%;
            transform: translateX(-50%);
            z-index: 1050;
        }

        .toast {
            margin-top: 10px;
        }

        body {
            background: linear-gradient(135deg, #28a745, #1b4332);
            min-height: 100vh;
        }

        .authentication-inner {
            max-width: 430px;
        }

        .card {
            border-radius: 20px;
        }

        .form-control {
            border-radius: 12px;
        }

        .btn {
            border-radius: 12px;
            font-weight: 600;
        }
    </style>
</head>

<body>

    <div class="container-xxl">
        <div class="authentication-wrapper authentication-basic container-p-y">
            <div class="authentication-inner">

                <!-- Toast -->
                <div class="bs-toast toast fade bg-danger"
                    role="alert"
                    aria-live="assertive"
                    aria-atomic="true">

                    <div class="toast-header">
                        <i class="bx bx-bell me-2"></i>
                        <div class="me-auto fw-semibold">Oops !!!</div>

                        <button type="button"
                            class="btn-close"
                            data-bs-dismiss="toast"></button>
                    </div>

                    <div class="toast-body">
                        Invalid Credentials
                    </div>
                </div>

                <!-- Login Card -->
                <div class="card shadow border-0 rounded-4">

                    <div class="card-body p-5">

                        <div class="app-brand justify-content-center mb-4">

                            <a href="{{ url('/') }}" class="app-brand-link">

                                <img src="{{ asset('sneatassets/assets/img/logo.png') }}"
                                    alt="Muscle Chow"
                                    style="width:100px;">

                            </a>

                        </div>

                        <h3 class="mb-2 text-center fw-bold">
                            Admin Portal
                        </h3>

                        <p class="text-center text-muted mb-4">
                            Muscle Chow
                        </p>

                        <form id="formAuthentication">

                            @csrf

                            <div class="mb-3">

                                <label class="form-label">
                                    Username
                                </label>

                                <input type="text"
                                    class="form-control form-control-lg"
                                    id="username"
                                    name="username"
                                    placeholder="Enter your username">

                            </div>

                            <div class="mb-3">

                                <div class="d-flex justify-content-between">
                                    <label class="form-label fw-semibold">
                                        Password
                                    </label>
                                </div>

                                <div class="input-group input-group-merge">

                                    <input type="password"
                                        id="password"
                                        name="password"
                                        class="form-control form-control-lg"
                                        placeholder="••••••••">

                                    <span class="input-group-text cursor-pointer" id="togglePassword">
                                        <i class="bx bx-hide"></i>
                                    </span>

                                </div>

                            </div>

                            <!-- <div class="mb-3">

                                <div class="form-check">

                                    <input class="form-check-input"
                                        type="checkbox"
                                        id="remember-me">

                                    <label class="form-check-label">
                                        Remember Me
                                    </label>

                                </div>

                            </div> -->

                            <div class="mb-3">

                                <button type="button"
                                    class="btn btn-success btn-lg w-100 logsubmit">

                                    <i class="bx bx-log-in-circle me-1"></i>

                                    Login

                                </button>

                            </div>

                        </form>

                    </div>

                </div>

            </div>

        </div>
    </div>

    <!-- JS -->

    <!-- <script src="{{ asset('sneatassets/assets/vendor/libs/jquery/jquery.js') }}"></script> -->

    <script src="{{ asset('sneatassets/assets/vendor/libs/popper/popper.js') }}"></script>

    <script src="{{ asset('sneatassets/assets/vendor/js/bootstrap.js') }}"></script>

    <script src="{{ asset('sneatassets/assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.js') }}"></script>

    <script src="{{ asset('sneatassets/assets/vendor/js/menu.js') }}"></script>

    <script src="{{ asset('sneatassets/assets/js/main.js') }}"></script>
    <script>
        $(document).on('click', '#togglePassword', function() {

            let password = $('#password');
            let icon = $(this).find('i');

            if (password.attr('type') === 'password') {

                password.attr('type', 'text');
                icon.removeClass('bx-hide').addClass('bx-show');

            } else {

                password.attr('type', 'password');
                icon.removeClass('bx-show').addClass('bx-hide');

            }

        });
    </script>
    <script>
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });

        $(document).on('click', '.logsubmit', function(e) {
            e.preventDefault();

            let username = $('#username').val().trim();
            let password = $('#password').val().trim();

            $.ajax({
                url: "{{ route('admin.login') }}",
                type: "POST",
                data: {
                    username: username,
                    password: password
                },

                success: function(response) {

                    if (response.status === 'success') {
                        window.location.href = response.redirect;
                    }

                },

                error: function(xhr) {

                    let message = "Invalid Username or Password.";

                    if (xhr.responseJSON && xhr.responseJSON.message) {
                        message = xhr.responseJSON.message;
                    }

                    $('.toast-body').text(message);

                    let toast = new bootstrap.Toast(document.querySelector('.bs-toast'));
                    toast.show();
                }

            });

        });
    </script>

</body>

</html>