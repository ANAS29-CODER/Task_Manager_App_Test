<!DOCTYPE html>
<!--
* CoreUI - Free Bootstrap Admin Template
* @version v3.2.0
* @link https://coreui.io
* Copyright (c) 2020 creativeLabs Łukasz Holeczek
* Licensed under MIT (https://coreui.io/license)
-->
<html lang="en">

<head>
    <base href="./">
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, shrink-to-fit=no">
    <title>Themar Admin</title>
    <link rel="stylesheet" href="{{ asset('assets/plugins/noty/noty.css') }}">
    <script src="{{ asset('assets/plugins/noty/noty.min.js') }}"></script>
    <link rel="manifest" href="{{ url('assets/admin/favicon/manifest.json') }}">
    <link rel="stylesheet" href="{{ url('assets/admin/css/style.css') }}">
    <!--css file for the otp form in admin panel-->
    <link rel="stylesheet" href="{{ url('assets/admin/css/otp-form.css') }}">
    @yield('css-code')


</head>

<body class="c-app">
    @include('admin.shared.sidebar')
    <div class="c-wrapper c-fixed-components">
        @include('admin.shared.header')
        <div class="c-body">
            <main class="c-main">
                <div class="container-fluid">
                    <div id="inj" class="fade-in">
                        @if (session('error'))
                            <div class="errorHandler alert alert-danger">
                                <i class="fa fa-times-sign"></i> {{ session('error') }}
                            </div>
                        @endif
                        @if (session('success'))
                            <div class="successHandler alert alert-success">
                                <i class="fa fa-ok"></i> {{ session('success') }}
                            </div>
                        @endif
                        @yield('content')
                    </div>
                </div>
            </main>
            @include('admin.shared.footer')
        </div>
    </div>
    @include('admin.shared.javascript')

    <script>
        document.addEventListener("DOMContentLoaded", function() {
            setTimeout(() => {
                let errorMsg = document.querySelector('.errorHandler');
                let successMsg = document.querySelector('.successHandler');

                if (errorMsg) {
                    errorMsg.style.transition = "opacity 0.5s ease";
                    errorMsg.style.opacity = "0";
                    setTimeout(() => errorMsg.remove(), 1000);
                }

                if (successMsg) {
                    successMsg.style.transition = "opacity 0.5s ease";
                    successMsg.style.opacity = "0";
                    setTimeout(() => successMsg.remove(), 1000);
                }
            }, 2000);
        });
    </script>


    <link href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css" rel="stylesheet" />
    <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>
</body>

</html>
