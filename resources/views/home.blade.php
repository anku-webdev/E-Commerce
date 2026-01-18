@extends('layout')
    @push('styles')
       @vite(['resources/css/home.css'])
    @endpush
@section('content')


<section id="hero-section">
    <div class="hero-carousel">
        <div class="slides">
            <div class="slide">
                <img src="{{ asset('images/sales-banner1-bg.webp') }}" alt="">
            </div>
            <div class="slide">
                <img src="{{ asset('images/sales-banner2-bg.webp') }}" alt="">
            </div>
            <div class="slide">
                <img src="{{ asset('images/sales-banner3-bg.webp') }}" alt="">
            </div>
        </div>
    </div>
</section>

<section id="product-category">
    <span><a href="home/mens">MEN</a></span>
    <span><a href="home/womens">WOMEN</a></span>
    <span><a href="home/kids">KIDS</a></span>
</section>

{{-- Top Picks --}}
<section>
    <h3 class="product-heading">Top Picks</h3>
    <div class="product-wrapper">
    @foreach ($topPicks as $topPick)
        <a href="/product/{{ $topPick['id'] }}" class="product-link">
            <div class="product-card">
                <img 
                    src="{{ asset($topPick['image']) }}" 
                    alt="{{ $topPick['name'] }}"
                    class="product-image"
                >
                <h3 class="product-title">
                    {{ $topPick['name'] }}
                </h3>

                <p class="product-price">
                    ₹{{ $topPick['price'] }}
                </p>

                <p class="product-rating">
                    ⭐ {{ $topPick['rating'] }}
                </p>

                <p class="product-desc">
                    {{ $topPick['description'] }}
                </p>
            </div>

        </a>
    @endforeach
    </div>
</section>

{{-- Trending Picks --}}
<section>
    <h3 class="product-heading">Trending Picks</h3>
    <div class="product-wrapper">
    @foreach ($trendingPicks as $trendingPick)
        <a href="/product/{{ $trendingPick['id'] }}" class="product-link">
            <div class="product-card">
                <img 
                    src="{{ asset($trendingPick['image']) }}" 
                    alt="{{ $trendingPick['name'] }}"
                    class="product-image"
                >
                <h3 class="product-title">
                    {{ $trendingPick['name'] }}
                </h3>

                <p class="product-price">
                    ₹{{ $trendingPick['price'] }}
                </p>

                <p class="product-rating">
                    ⭐ {{ $trendingPick['rating'] }}
                </p>

                <p class="product-desc">
                    {{ $trendingPick['description'] }}
                </p>
            </div>

        </a>
    @endforeach
    </div>
</section>

{{-- Stylish Collection --}}
<section>
    <h3 class="product-heading">Stylished Collection</h3>
    <div class="product-wrapper">
    @foreach ($stylishCollections as $stylishCollection)
        <a href="/product/{{ $stylishCollection['id'] }}" class="product-link">
            <div class="product-card">
                <img 
                    src="{{ asset($stylishCollection['image']) }}" 
                    alt="{{ $stylishCollection['name'] }}"
                    class="product-image"
                >
                <h3 class="product-title">
                    {{ $stylishCollection['name'] }}
                </h3>

                <p class="product-price">
                    ₹{{ $stylishCollection['price'] }}
                </p>

                <p class="product-rating">
                    ⭐ {{ $stylishCollection['rating'] }}
                </p>

                <p class="product-desc">
                    {{ $stylishCollection['description'] }}
                </p>
            </div>

        </a>
    @endforeach
    </div>
</section>

{{-- Top Selling --}}
<section>
    <h3 class="product-heading">Top Selling</h3>
    <div class="product-wrapper">
    @foreach ($topSellings as $topSelling)
        <a href="/product/topSelling/{{ $topSelling['id'] }}" class="product-link">
            <div class="product-card">
                <img 
                    src="{{ asset($topSelling['image']) }}" 
                    alt="{{ $topSelling['name'] }}"
                    class="product-image"
                >
                <h3 class="product-title">
                    {{ $topSelling['name'] }}
                </h3>

                <p class="product-price">
                    ₹{{ $topSelling['price'] }}
                </p>

                <p class="product-rating">
                    ⭐ {{ $topSelling['rating'] }}
                </p>

                <p class="product-desc">
                    {{ $topSelling['description'] }}
                </p>
            </div>

        </a>
    @endforeach
    </div>
</section>

@endsection
