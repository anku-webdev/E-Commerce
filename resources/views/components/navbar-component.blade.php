<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Navbar</title>
    <link href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css" rel="stylesheet">
    @vite(['resources/css/navbar.css', 'resources/js/app.js','resources/js/productCard.js'])

</head>
<body>
    @php
    $cartCount = count(session('cart', []));
@endphp

    <nav class="navbar">
        <div class="nav-overlay">
        </div>
            <div class="cursor"></div>
            <div class="logo">   
                <svg height="80" width="270" viewBox="0 0 260 60" xmlns="http://www.w3.org/2000/svg">
                    <text
                        x="30%"
                        y="50%"
                        text-anchor="middle"
                        dominant-baseline="middle"
                        font-family="Bodoni Moda, serif"
                        font-size="15"
                        font-weight="700"
                        letter-spacing="3"
                        fill="#fff">
                        SHOES STORE
                    </text>
                </svg>
            </div>
        <ul class="nav-links">
            <li><a href="/">Home</a></li>
            <li><a href="/home/mens">Men</a></li>
            <li><a href="/home/womens">Women</a></li>
            <li><a href="/home/kids">Kids</a></li>
            <li><a href="/contact">Contact</a></li>
        </ul>
    <div class="nav-search">
        <form action="{{ route('product.search') }}" method="GET" class="search-input">
            <input
             type="text"
             id="nav-search"
             name="query"
             placeholder="Search Product..."
            value="{{ request('query') }}" >
            <i class="bx bx-search"></i>
        </form>
    </div>
    <div class="account">
        <h3 id="userdetails">
            @if(session()->has('user'))
                 {{ session('user') }}
            @else
            <h4>NO,USER</h4>
            @endif
        </h3>
         <span class="icon">▼</span>
        <div class="dropdown-lists">
            <a href="/profile">Profile</a>
        </div>
    </div>

    <div class="nav-icons">
        <a href="/cart"><i class="bx bx-cart"></i></a>
        <span class="cart-no">{{$cartCount }}</span>
            @if(session()->has('user'))
                <a href="/profile"><i class="bx bx-user"></i></a>
            @else
            <a href="{{route('signUp')}}"><i class="bx bx-user"></i></a>
            @endif
        </div>
    </div>

    <div class="menu-toggle" style="display:none">
        <i class="bx bx-menu"></i>
    </div>
</nav>

</body>
</html>