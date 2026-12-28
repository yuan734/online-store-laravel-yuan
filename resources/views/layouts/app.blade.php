
<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap CSS -->
    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.1/dist/css/bootstrap.min.css"
        rel="stylesheet"
        crossorigin="anonymous"
    >

    <!-- Custom CSS -->
    <link
        href="{{ asset('/css/app.css') }}"
        rel="stylesheet"
    >

    <title>@yield('title', 'Toko Yuan')</title>
</head>

<body>

    <!-- Header -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-secondary py-4">
        <div class="container">

            <!-- Brand -->
            <a
                class="navbar-brand"
                href="{{ route('home.index') }}"
            >
                Toko Yuan
            </a>

            <!-- Navbar Toggler -->
            <button
                class="navbar-toggler"
                type="button"
                data-bs-toggle="collapse"
                data-bs-target="#navbarNavAltMarkup"
                aria-controls="navbarNavAltMarkup"
                aria-expanded="false"
                aria-label="Toggle navigation"
            >
                <span class="navbar-toggler-icon"></span>
            </button>

            <!-- Navbar Menu -->
            <div
                class="collapse navbar-collapse"
                id="navbarNavAltMarkup"
            >
                <div class="navbar-nav ms-auto">

                    <!-- Home -->
                    <a
                        class="nav-link active"
                        href="{{ route('home.index') }}"
                    >
                        Home
                    </a>

                    <!-- Products -->
                    <a
                        class="nav-link active"
                        href="{{ route('product.index') }}"
                    >
                        Products
                    </a>

                    <!-- Cart - CHAPTER 25 -->
                    <a
                        class="nav-link active"
                        href="{{ route('cart.index') }}"
                    >
                        Cart
                    </a>

                    <!-- About -->
                    <a
                        class="nav-link active"
                        href="{{ route('home.about') }}"
                    >
                        About
                    </a>

                    <!-- Pembatas Menu -->
                    <div class="vr bg-white mx-2 d-none d-lg-block"></div>

                    <!-- Jika Belum Login -->
                    @guest

                        <!-- Login -->
                        <a
                            class="nav-link active"
                            href="{{ route('login') }}"
                        >
                            Login
                        </a>

                        <!-- Register -->
                        <a
                            class="nav-link active"
                            href="{{ route('register') }}"
                        >
                            Register
                        </a>

                    @else

                        <!-- My Orders - CHAPTER 28 -->
                        <a
                            class="nav-link active"
                            href="{{ route('myaccount.orders') }}"
                        >
                            My Orders
                        </a>

                        <!-- Logout -->
                        <form
                            id="logout"
                            action="{{ route('logout') }}"
                            method="POST"
                        >
                            @csrf

                            <button
                                type="submit"
                                class="nav-link active bg-transparent border-0"
                            >
                                Logout
                            </button>

                        </form>

                    @endguest

                </div>
            </div>

        </div>
    </nav>
    <!-- End Header -->


    <!-- Subtitle -->
    <header class="masthead bg-primary text-white text-center py-4">

        <div class="container d-flex align-items-center flex-column">

            <h2>
                @yield('subtitle', 'Selamat Datang di Toko Yuan')
            </h2>

        </div>

    </header>
    <!-- End Subtitle -->


    <!-- Content -->
    <main class="container my-4">

        @yield('content')

    </main>
    <!-- End Content -->


    <!-- Footer -->
    <footer class="copyright py-4 text-center text-white">

        <div class="container">

            <small>
                Copyright -

                <a
                    class="text-reset fw-bold text-decoration-none"
                    target="_blank"
                    rel="noopener noreferrer"
                    href="https://www.instagram.com/yuumek_/"
                >
                    Yuan Pratama Putra
                </a>

            </small>

        </div>

    </footer>
    <!-- End Footer -->


    <!-- Bootstrap JavaScript -->
    <script
        src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.1/dist/js/bootstrap.bundle.min.js"
        crossorigin="anonymous"
    ></script>

</body>

</html>
