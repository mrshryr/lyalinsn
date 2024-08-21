<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description"
        content="Responsive Bootstrap4 Shop Template, Created by Imran Hossain from https://imransdesign.com/">

    @livewireStyles
    @livewireScripts
    <!-- title -->
    <title>alsrri</title>

    <!-- favicon -->
    <link rel="shortcut icon" type="image/png" href="{{ asset('assets/img/favicon.png') }}">
    <!-- google font -->
    <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,400,700" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css?family=Poppins:400,700&display=swap" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@200..1000&display=swap" rel="stylesheet">

    <link href="https://use.fontawesome.com/releases/v5.0.1/css/all.css" rel="stylesheet">



    <!-- fontawesome -->
    <link rel="stylesheet" href="{{ asset('assets/css/all.min.css') }}">
    <!-- bootstrap -->
    <link rel="stylesheet" href="{{ asset('assets/bootstrap/css/bootstrap.min.css') }}">
    <!-- owl carousel -->
    <link rel="stylesheet" href="{{ asset('assets/css/owl.carousel.css') }}">
    <!-- magnific popup -->
    <link rel="stylesheet" href="{{ asset('assets/css/magnific-popup.css') }}">
    <!-- animate css -->
    <link rel="stylesheet" href="{{ asset('assets/css/animate.css') }}">
    <!-- mean menu css -->
    <link rel="stylesheet" href="{{ asset('assets/css/meanmenu.min.css') }}">
    <!-- main style -->
    <link rel="stylesheet" href="{{ asset('assets/css/main.css') }}">
    <!-- responsive -->
    <link rel="stylesheet" href="{{ asset('assets/css/responsive.css') }}">


 <style>
      .site-logo {
      position: absolute;
      top: -30px;
      left: 0;
      max-width: 150px;
    }
    #basket-icon {
        position: fixed;
        top: 100px; /* Adjust as needed */
        left: 20px;
        transform: translateX(-50%);
        top: 100px; /* Adjust based on your header's height */
        transition: top 0.3s ease;
        z-index: 10; /* Lower than the mobile menu */
    }

   

    .mobile-menu.active {
        display: block; /* Show when active */
    }
</style>


</head>


<body>
  

    <div class="parent-container">
        <a href="/">
            <img src="{{ asset('assets/img/logon (2).png') }}" alt="Site Logo" style="width: 600px" class="site-logo">
           
        </a>
    </div>
     <br>
     <br>
    <!--PreLoader-->
    <div class="loader">
        <div class="loader-inner">
            <div class="circle"></div>
        </div>
    </div>
    <!--PreLoader Ends-->

    <!-- header -->
    <div class="top-header-area" id="sticker">
        <div class="container">
            <div class="row">
                <div class="col-lg-12 col-sm-12 text-center">
                    <div class="main-menu-wrap">
                        <!-- logo -->
                       
                        <!-- logo -->

                        <!-- menu start -->
                        <nav class="main-menu">
                            <ul>


                                </li>
                                 {{-- <li><a href="/product">المنتجات</a></li>
                                <li><a href="/category">الاقسام</a></li>--}}
                                @if (Auth::user() && Auth::user()->role == 'admin')
                                <li><a href="/addproduct">اضافة منتج</a></li>

                                @endif
                                <li><a href="/">الرئيسية</a></li>
                               <li><a href="/prods"> المنتجات </a></li>
                                {{--<li><a href="/categor">الاقسام </a></li>--}}
                                <li><a href="/reviews"> اراء العملاء</a></li>




                                @guest
                                @if (Route::has('login'))
                                <li class="nav-item">
                                    <a class="nav-link" href="{{ route('login') }}">تسجيل الدخول</a>
                                </li>
                                @endif

                                @if (Route::has('register'))
                                <li class="nav-item">
                                    <a class="nav-link" href="{{ route('register') }}">انشاء حساب</a>
                                </li>
                                @endif
                                @else
                                <li>
                                    <a href="#">
                                        {{ Auth::user()->name }}
                                    </a>
                                </li>

                                <li>

                                    <a href="{{ route('logout') }}" onclick="event.preventDefault();
														 document.getElementById('logout-form').submit();">
                                        تسجيل الخروج
                                    </a>

                                    <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                                        @csrf
                                    </form>
                                </li>
                                @endguest




                               {{-- <li><a href="news.html">News</a>
                                    <ul class="sub-menu">
                                        <li><a href="news.html">News</a></li>
                                        <li><a href="single-news.html">Single News</a></li>
                                    </ul>
                                </li>--}}


                                <li>
                                 <div class="header-icons">


                                        

                                        
                                    {{--<a class="mobile-show search-bar-icon"  id="search-toggle">
                                        <i class="fas fa-search"></i>
                                    </a>
                                                <a class="shopping-cart" href="/carrt">
                                                    <i class="fa fa-shopping-cart"> </i>
                                                    @livewire('carts')
                                                </a>--}}

                                    </div>
                                </li>
                            </ul>
                        </nav>
                         {{--<a class="mobile-show search-bar-icon" href="#"><i class="fas fa-search"></i></a>--}}
                         <a class="shopping-cart" href="/carrt" id="basket-icon">
                            <i class="fa fa-shopping-cart"></i>
                            @livewire('carts')
                        </a>
                        
                        <script src="{{ asset('assets/js/jquery-1.11.3.min.js') }}"></script>
    <script>
        $(document).ready(function() {
            // Handle mobile menu toggle
            $('.mobile-menu-toggle').click(function() {
                $('.mobile-menu').toggleClass('active');
            });

            $(window).scroll(function() {
                var scrollTop = $(this).scrollTop();
                var newTop = Math.max(100 - scrollTop / 5, 80);
                $('#basket-icon').css('top', newTop + 'px');
            });
        });
    </script>
                        
                        <div class="mobile-menu"></div>
                        
                        <!-- menu end -->
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- end header -->

    <!-- search area -->
    {{--<div class="search-area" id="search-area">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <span class="close-btn" id="search-close"><i class="fas fa-window-close"></i></span>
                    <div class="search-bar">
                        <div class="search-bar-tablecell">
                            <h3>البحث عن المنتجات:</h3>
                            @livewire('user-table')
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>--}}
    <!-- end search area -->

    <!-- home page slider -->
    {{--<div class="homepage-slider">
        <!-- single home slider -->
        <div class="single-homepage-slider homepage-bg-1">
            <div class="container">
                <div class="row">
                    <div class="col-md-2 col-lg-5 offset-lg-1 offset-xl-0">
                        <div class="hero-text">
                            <div class="hero-text-tablecell">
                                <p class="subtitle">Fresh & Organic</p>
                                <h1>Delicious Seasonal Fruits</h1>
                                <div class="hero-btns">
                                    <a href="shop.html" class="boxed-btn">Fruit Collection</a>
                                    <a href="contact.html" class="bordered-btn">Contact Us</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- single home slider -->
        <div class="single-homepage-slider homepage-bg-2">
            <div class="container">
                <div class="row">
                    <div class="col-lg-2 offset-lg-1 text-center">
                        <div class="hero-text">
                            <div class="hero-text-tablecell">
                                <p class="subtitle">Fresh Everyday</p>
                                <h1>100% Organic Collection</h1>
                                <div class="hero-btns">
                                    <a href="shop.html" class="boxed-btn">Visit Shop</a>
                                    <a href="contact.html" class="bordered-btn">Contact Us</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- single home slider -->
        <div class="single-homepage-slider homepage-bg-3">
            <div class="container">
                <div class="row">
                    <div class="col-lg-2 offset-lg-1 text-right">
                        <div class="hero-text">
                            <div class="hero-text-tablecell">
                                <p class="subtitle">Mega Sale Going On!</p>
                                <h1>Get December Discount</h1>
                                <div class="hero-btns">
                                    <a href="shop.html" class="boxed-btn">Visit Shop</a>
                                    <a href="contact.html" class="bordered-btn">Contact Us</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>--}}

    {{-- @php
    App::setLocale('ar');
    @endphp

    <h1>{{ trans('messages.welcome') }}</h1>
    <p>{{ trans('messages.about') }}</p>



    <form action="{{ route('setLocale') }}" method="POST">
        @csrf
        <select name="locale" id="locale" onchange="this.form.submit()">
            <option value="en" {{ session('locale')=='en' ? 'selected' : '' }}>English</option>
            <option value="ar" {{ session('locale')=='ar' ? 'selected' : '' }}>عربي</option>

        </select>
    </form>

    <!-- Display message in Spanish -->
    <p>@lang('messages.welcome')</p>--}}
    {{-- <form action="{{ route('SetLocale') }}" method="POST">
        @csrf
        <select name="locale" id="locale" onchange="this.form.submit()">
            <option value="en" {{ session('locale')=='en' ? 'selected' : '' }}>English</option>
            <option value="ar" {{ session('locale')=='ar' ? 'selected' : '' }}>عربي</option>
        </select>
    </form>
    --}}

    {{-- <form action="{{ route('setLocale','en') }}" method="POST">
        @csrf
        <button type="submit">English</button>

    </form>
    <form action="{{ route('setLocale','ar') }}" method="POST">
        @csrf
        <button type="submit">عربي</button>

    </form>--}}







   





    @yield('content')




















    <div class="footer-area">
        <div class="container">
            <div class="row">
                <div class="col-lg-3 col-md-6">
                    <div class="footer-box about-widget">
                        <h2 class="widget-title">About us</h2>
                        <p>Ut enim ad minim veniam perspiciatis unde omnis iste natus error sit voluptatem accusantium
                            doloremque laudantium, totam rem aperiam, eaque ipsa quae.</p>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="footer-box get-in-touch">
                        <h2 class="widget-title">Get in Touch</h2>
                        <ul>
                            <li> MAKKAH</li>
                            <li>s.w.h.s@hotmail.com</li>
                            <li>+966 58 123 7756</li>
                        </ul>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="footer-box pages">
                        <h2 class="widget-title">Pages</h2>
                        <ul>
                            <li><a href="/">Home</a></li>
                            <li><a href="about.html">About</a></li>
                            <li><a href="/prods">Shop</a></li>
                            <li><a href="news.html">News</a></li>
                            <li><a href="contact.html">Contact</a></li>
                        </ul>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="footer-box subscribe">
                        <h2 class="widget-title">Subscribe</h2>
                        <p>Subscribe to our mailing list to get the latest updates.</p>
                        <form action="index.html">
                            <input type="email" placeholder="Email">
                            <button type="submit"><i class="fas fa-paper-plane"></i></button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- end footer -->

    <!-- copyright -->
    <div class="copyright">
        <div class="container">
            <div class="row">
                <div class="col-lg-6 col-md-12">
                    <p>Copyrights &copy; 2019 - <a href="https://imransdesign.com/">Imran Hossain</a>, All Rights
                        Reserved.</p>
                </div>
                <div class="col-lg-6 text-right col-md-12">
                    <div class="social-icons">
                        <ul>
                            <li><a href="#" target="_blank"><i class="fab fa-facebook-f"></i></a></li>
                            <li><a href="#" target="_blank"><i class="fab fa-twitter"></i></a></li>
                            <li><a href="https://www.instagram.com/mr_shryr/" target="_blank"><i class="fab fa-instagram"></i></a></li>
                            <li><a href="#" target="_blank"><i class="fab fa-linkedin"></i></a></li>
                            <li><a href="#" target="_blank"><i class="fab fa-dribbble"></i></a></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- end copyright -->

    <!-- jquery -->
    <script src="{{ asset('assets/js/jquery-1.11.3.min.js') }}"></script>
    <!-- bootstrap -->
    <script src="{{ asset('assets/bootstrap/js/bootstrap.min.js') }}"></script>
    <!-- count down -->
    <script src="{{ asset('assets/js/jquery.countdown.js') }}"></script>
    <!-- isotope -->
    <script src="{{ asset('assets/js/jquery.isotope-3.0.6.min.js') }}"></script>
    <!-- waypoints -->
    <script src="{{ asset('assets/js/waypoints.js') }}"></script>
    <!-- owl carousel -->
    <script src="{{ asset('assets/js/owl.carousel.min.js') }}"></script>
    <!-- magnific popup -->
    <script src="{{ asset('assets/js/jquery.magnific-popup.min.js') }}"></script>
    <!-- mean menu -->
    <script src="{{ asset('assets/js/jquery.meanmenu.min.js') }}"></script>
    <!-- sticker js -->
    <script src="{{ asset('assets/js/sticker.js') }}"></script>
    <!-- main js -->
    <script src="{{ asset('assets/js/main.js') }}"></script>

    <x-image-library-scripts />
    
    

</body>

</html>