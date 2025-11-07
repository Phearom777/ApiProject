<!DOCTYPE html>
<html lang="en">

<head>
    <title>@yield('title')</title>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="{{ url('css/frontend/theme.css') }}" rel="stylesheet">
    <link
        href="{{ url('https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css') }}"rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
</head>

<body>
    <header>
        <div class="container">
            <div class="logo">
                <a href="/">
                    <h3 class="fw-bold  text-dark drop-shadow">PR Shop</h3>
                </a>
            </div>

            <div class="menu-toggle" id="menu-toggle">
                <span class="bar"></span>
                <span class="bar"></span>
                <span class="bar"></span>
            </div>

            <ul class="menu" id="menu">
                <li><a href="/">HOME</a></li>
                <li><a href="/shop">SHOP</a></li>
                <li><a href="/news">NEWS</a></li>

            </ul>
            <div class="search-signup d-flex  gap-2 align-middle ">
                <div class="search w-100 ">
                    <form action="/search" method="get">
                        <input type="text" name="s" class="box" placeholder="SEARCH HERE" />
                        <button type="submit">
                            <div
                                style="background-image: url('uploads/search.png');
                                        width: 28px;
                                        height: 28px;
                                        background-position: center;
                                        background-size: contain;
                                        background-repeat: no-repeat;">
                            </div>
                        </button>
                    </form>
                </div>
                <div class="signup d-flex justify-content-end align-items-center gap-2 ms-2">

                    @auth
                        <div class="profile d-flex ms-3 align-middle gap-3">
                            <div class="dropdown ">
                                <a href="#" class="d-flex align-items-center text-decoration-none " id="dropdownUser"
                                    data-bs-toggle="dropdown" aria-expanded="false">
                                    <img src="{{ Auth::user()->profile }}" alt="profile" class="rounded-circle me-2"
                                        width="30" height="30">
                                </a>
                                <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="dropdownUser">
                                    <li><a class="dropdown-item" href="#">{{ Auth::user()->name }} </a></li>
                                    <li><a class="dropdown-item" href="#">Settings</a></li>
                                    <li>
                                        <hr class="dropdown-divider">
                                    </li>
                                    <li><a class="dropdown-item text-danger" href="{{ route('LogOut') }}">Logout</a></li>
                                </ul>
                            </div>
                            <a href="/cart" class="cart position-relative">
                                <i class="bi bi-bag-check-fill fs-5"></i>
                                <span
                                    class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                                    2
                                    <span class="visually-hidden">unread messages</span>
                                </span>
                            </a>
                        </div>
                    @else
                        <a href="{{ route('login') }}" class="btn btn-primary text-nowrap">Sign In</a>
                        <a href="{{ route('signUp') }}" class="btn  btn-danger text-nowrap">Sign Up</a>
                
                    @endauth
                </div>

            </div>


        </div>
    </header>

    @yield('content')
    <footer>
        <span>
            AllRight Recieved @ 2023
        </span>
    </footer>

</body>
<script src="{{ url('https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js') }}"></script>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
    $(document).ready(function() {
        $('#menu-toggle').click(function() {
            $('#menu').toggleClass('active');
            $(this).toggleClass('active');
        });

        $('.title').each(function() {
            let fullText = $(this).text();
            if (fullText.length > 25) {
                let shortText = fullText.substring(0, 25) + '...';
                $(this).text(shortText);
            }
        });
    });
</script>

</html>
