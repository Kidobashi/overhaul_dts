<!--
=========================================================
* Soft UI Dashboard - v1.0.3
=========================================================

* Product Page: https://www.creative-tim.com/product/soft-ui-dashboard
* Copyright 2021 Creative Tim (https://www.creative-tim.com)
* Licensed under MIT (https://www.creative-tim.com/license)

* Coded by Creative Tim

=========================================================

* The above copyright notice and this permission notice shall be included in all copies or substantial portions of the Software.
-->
<!DOCTYPE html>
<html lang="en">

<head>
    <link rel="shortcut icon"
        href="https://res.cloudinary.com/dzmirzsow/image/upload/v1683815740/samples/doctrasys/cmulogo_jjowho.png">
    <title>{{ config('app.name', 'Laravel') }}</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <!-- Bootstrap & jQuery file -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.1/jquery.min.js"></script>
    {{-- <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.5.3/dist/js/bootstrap.bundle.min.js"></script> --}}
    <!-- Link to your Javascript file -->

    <script src="https://kit.fontawesome.com/7e4de09da3.js" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-beta.1/dist/js/select2.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous">
    </script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Biryani&family=Raleway:wght@600&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,400,600,700" rel="stylesheet" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/normalize/8.0.1/normalize.min.css"
        integrity="sha512-NhSC1YmyruXifcj/KFRWoC561YpHpc5Jtzgvbuzx5VozKpWvQ+4nXhPdFgmx8xqexRcpAglTj9sIBWINXa8x5w=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />

    <link rel="stylesheet" type="text/css"
        href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css">
    <!-- In the <head> section of your layout file -->
    {{-- <link rel="stylesheet" href="{{ asset('css/sweetalert2.min.css') }}"> --}}

    <!-- Before the closing </body> tag of your layout file -->
    {{-- <script src="{{ asset('vendor/sweetalert/sweetalert.all.js') }}"></script> --}}
    <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/js/toastr.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.9.2/html2pdf.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js"
        integrity="sha384-IQsoLXl5PILFhosVNubq5LC7Qb9DXgDA9i+tQ8Zj3iwWAwPtgFTxbJ8NT4GN1R8p" crossorigin="anonymous">
    </script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@10.16.0/dist/sweetalert2.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@10.16.0/dist/sweetalert2.min.js"></script>
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
    <link rel="stylesheet"
        href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" />
</head>

<body>

    <style>
        /* Import the Montserrat font from Google Fonts */
        @import url('https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;500;600;700&display=swap');

        /* Set the font family for the body element */
        html,
        body {
            background-color: rgb(235, 221, 196);
            height: 100%;
            width: 100%;
            padding-bottom: 50px;
            font-family: 'Montserrat', sans-serif;
            background-size: cover;
            background-repeat: no-repeat;
            overflow-x: hidden;
            overflow-y: auto;
        }

        .dropdown-menu {
            max-height: 200px;
            overflow-y: auto;
        }


        /* Style the heading element with Montserrat font */
        h1,
        h2,
        h3,
        h4,
        h5,
        h6 {
            font-family: 'Montserrat', sans-serif;
            font-weight: 600;
            letter-spacing: 1px;
            line-height: 1.2;
        }

        /* Style the paragraphs with Montserrat font */
        p {
            font-family: 'Montserrat', sans-serif;
            font-weight: 400;
            font-size: 1em;
            line-height: 1.5;
        }

        footer {
            position: fixed;
            bottom: 0;
            left: 0;
            right: 0;
        }

        .levitating-div {
            box-shadow: 0 15px 15px rgba(0, 0, 0, 0.2);
            transition: all 0.150s ease-in-out;
        }

        .levitating-div:hover {
            box-shadow: 0 25px 25px rgba(0, 0, 0, 0.4);
            transform: translateY(-5px);
        }

        /* *:not(input) {
  user-select: none;
  -moz-user-select: none;
  -webkit-user-select: none;
  -ms-user-select: none;
} */

        .content {
            min-height: 100%;
            width: 100%;
            float: right;
        }

        .my-container {
            transition: 0.4s;
        }

        .active-nav {
            margin-left: 0;
        }

        /* for main section */
        .active-cont {
            margin-left: 180px;
        }

        .fa-sharp,
        .side-navbar a:hover:not(.active) {
            box-shadow: inset 550px 0 0 0 #000000;
            color: white;
            border-radius: 10px;
        }
    </style>
    @if (session('verified'))
        <script>
            Swal.fire({
                icon: 'success',
                title: 'Verification successful',
            });
        </script>
    @endif

    @if (session('pdfFileError'))
        <script>
            Swal.fire({
                icon: 'error',
                title: 'File attached should be PDF',
            });
        </script>
    @endif

    @if (session('norole'))
        <script>
            Swal.fire({
                icon: 'error',
                title: 'You are not assigned with any role, contact the system administrator for assistance.',
            });
        </script>
    @endif

    <header>
        @include('layouts.navbars.auth.nav')
    </header>

    <div class="content" id="app">
        @yield('content')
    </div>

    <footer class="footer bg-light mt-5 py-3">
        <div class="container text-center">
            <span class="text-muted">&copy; {{ date('Y') }} {{ config('app.name') }}</span>
        </div>
        <footer>
            <script>
                @if (Session::has('message'))
                    toastr.options = {
                        "closeButton": true,
                        "progressBar": true
                    }
                    toastr.success("{{ session('message') }}");
                @endif

                @if (Session::has('error'))
                    toastr.options = {
                        "closeButton": true,
                        "progressBar": true
                    }
                    toastr.error("{{ session('error') }}");
                    @foreach ($errors->all() as $error)
                        toastr.error("{{ session('error') }}");
                    @endforeach
                @endif

                @if (Session::has('info'))
                    toastr.options = {
                        "closeButton": true,
                        "progressBar": true
                    }
                    toastr.info("{{ session('info') }}");
                @endif

                @if (Session::has('warning'))
                    toastr.options = {
                        "closeButton": true,
                        "progressBar": true
                    }
                    toastr.warning("{{ session('warning') }}");
                @endif
            </script>
            <!-- <script src="/node_modules/@fortawesome/fontawesome-free/js/all.min.js"></script> -->

            <script>
                $(document).ready(function() {

                    $('ul.nav-item > li')
                        .click(function(e) {
                            $('ul.nav-item > li')
                                .removeClass('active');
                            $(this).addClass('active');
                        });
                });
                $(function() {
                    $('[data-toggle="tooltip"]').tooltip()
                })
            </script>

</body>

</html>
