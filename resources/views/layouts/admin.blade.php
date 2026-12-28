<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.1/dist/css/bootstrap.min.css"
        rel="stylesheet"
        crossorigin="anonymous"
    >

    <link href="{{ asset('/css/admin.css') }}" rel="stylesheet">

    <title>@yield('title', 'Admin - Online Store')</title>
</head>

<body>

    <div class="row g-0">

        <!-- Sidebar -->
        <div class="p-3 col fixed text-white admin-sidebar">

            <a
                href="{{ route('admin.home.index') }}"
                class="text-white text-decoration-none"
            >
                <span class="fs-4">Admin Panel</span>
            </a>

            <hr>

            <ul class="nav flex-column">

                <li>
                    <a
                        href="{{ route('admin.home.index') }}"
                        class="nav-link text-white"
                    >
                        - Admin - Home
                    </a>
                </li>

                <li>
                    <a
                        href="{{ route('admin.product.index') }}"
                        class="nav-link text-white"
                    >
                        - Admin - Products
                    </a>
                </li>

                <li>
                    <a
                        href="{{ route('home.index') }}"
                        class="mt-2 btn btn-back-home"
                    >
                        Go back to the home page
                    </a>
                </li>

            </ul>

        </div>
        <!-- End Sidebar -->


        <!-- Main Content -->
        <div class="col content-grey">

            <nav class="p-3 shadow text-end admin-header">

                <span class="profile-font me-2">
                    Admin
                </span>

                <img
                    class="img-profile rounded-circle"
                    src="{{ asset('/img/admin_profile.jpg') }}"
                    alt="Admin Profile"
                >

            </nav>

            <div class="g-0 m-5">
                @yield('content')
            </div>

        </div>
        <!-- End Main Content -->

    </div>


    <!-- Footer -->
    <footer class="copyright py-4 text-center text-white">
        <div class="container">
            <small>
                Copyright - Yuan Pratama Putra
            </small>
        </div>
    </footer>
    <!-- End Footer -->


    <script
        src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.1/dist/js/bootstrap.bundle.min.js"
        crossorigin="anonymous"
    ></script>

</body>

</html>