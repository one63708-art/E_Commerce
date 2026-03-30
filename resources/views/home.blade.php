@extends('layouts.app')

@section('title', 'NEXUS GAMING — Next-Gen PC Store')

@section('content')
    <!-- Hero Section -->
    <div class="bg-primary text-white py-5 mb-5">
        <div class="container">
            <div class="row">
                <div class="col-lg-8 mx-auto text-center">
                    <div style="font-family:'Share Tech Mono',monospace; font-size:0.75rem; letter-spacing:0.2em; color:var(--primary-color); text-transform:uppercase; margin-bottom:0.75rem;">
                        &gt;&gt; SYSTEM ONLINE // NEXUS GAMING STORE
                    </div>
                    <h1 class="display-1 fw-bold mb-4">
                        DOMINATE<br><span style="color:var(--primary-color);">EVERY GAME</span>
                    </h1>
                    <p style="font-family:'Rajdhani',sans-serif; font-size:1rem; letter-spacing:0.15em; text-transform:uppercase; color:#aaa; margin-bottom:2rem;">
                        Premium Gaming PCs &amp; Components — Built to Win
                    </p>
                    <a href="{{ route('products.index') }}" class="btn btn-primary btn-lg px-5">
                        <i class="fas fa-bolt me-2"></i>Shop Now
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Featured Products -->
    <div class="container py-4">
        <div class="row mb-4">
            <div class="col-12 text-center">
                <div style="font-family:'Share Tech Mono',monospace; font-size:0.7rem; letter-spacing:0.2em; color:var(--primary-color); text-transform:uppercase; margin-bottom:0.5rem;">&gt;&gt; FEATURED LOADOUT</div>
                <h2 class="display-4 fw-bold mb-2">Featured Products</h2>
                <p class="lead">Top-tier gear for elite players</p>
                <div class="glow-divider w-25 mx-auto mt-3" style="height:2px;"></div>
            </div>
        </div>

        <div class="row g-4">
            @forelse($featuredProducts as $product)
                <div class="col-md-6 col-lg-3">
                    <div class="card product-card h-100 border-0">
                        @php
                            $categoryMap = [
                                'desktop'     => 'desktop',
                                'laptop'      => 'laptop',
                                'monitor'     => 'monitor',
                                'peripherals' => 'peripherals',
                                'headset'     => 'headset',
                                'components'  => 'components',
                            ];
                            $cat = strtolower($product->category ?? '');
                            $imgFile = $categoryMap[$cat] ?? 'default';
                        @endphp
                        <div class="product-card-img-wrap">
                            <img src="{{ asset('images/products/' . $imgFile . '.png') }}"
                                 alt="{{ $product->name }}"
                                 class="product-card-img"
                                 style="height:200px;"
                                 onerror="this.parentElement.innerHTML='<div class=\'product-image-placeholder\' style=\'height:200px;\'><div class=\'text-center\' style=\'position:relative;z-index:1;\'><i class=\'fas fa-microchip fa-4x mb-2\'></i><p class=\'mb-0\'>Product Image</p></div></div>'">
                        </div>
                        <div class="card-body p-3">
                            <h5 class="card-title mb-2">{{ $product->name }}</h5>
                            <p class="card-text text-muted" style="font-size:0.8rem; line-height:1.5;">{{ Str::limit($product->description, 80) }}</p>
                            <div class="d-flex justify-content-between align-items-center mt-2">
                                <span class="h3 text-primary fw-bold mb-0">${{ number_format($product->price, 2) }}</span>
                                <span class="badge bg-{{ $product->stock > 0 ? 'success' : 'danger' }}">
                                    {{ $product->stock > 0 ? 'In Stock' : 'Out of Stock' }}
                                </span>
                            </div>
                        </div>
                        <div class="card-footer">
                            @if($product->stock > 0)
                                <button class="btn btn-primary w-100 mb-2" onclick="addToCart('{{ $product->id }}', '{{ addslashes($product->name) }}', '{{ $product->price }}', '{{ $product->stock }}')">
                                    <i class="fas fa-shopping-cart me-1"></i>Add to Cart
                                </button>
                            @else
                                <button class="btn btn-secondary w-100 mb-2" disabled>
                                    <i class="fas fa-times-circle me-1"></i>Out of Stock
                                </button>
                            @endif
                            <button class="btn btn-outline-primary w-100" onclick="showProductDetail('{{ $product->id }}')">
                                <i class="fas fa-eye me-1"></i>Quick View
                            </button>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12">
                    <div class="alert alert-info text-center p-4">
                        <i class="fas fa-satellite-dish fa-2x mb-3 d-block"></i>
                        <h5 style="font-family:'Orbitron',sans-serif; text-transform:uppercase; font-size:0.9rem;">No products online yet</h5>
                        <p class="mb-0" style="font-family:'Rajdhani',sans-serif;">Check back soon for new gear drops!</p>
                    </div>
                </div>
            @endforelse
        </div>

        <div class="text-center mt-5">
            <a href="{{ route('products.index') }}" class="btn btn-outline-primary btn-lg px-5">
                View All Products <i class="fas fa-chevron-right ms-2"></i>
            </a>
        </div>
    </div>

    <!-- Features Strip -->
    <div class="bg-dark text-white mt-5">
        <div class="container">
            <div class="row text-center g-4">
                <div class="col-md-4">
                    <div class="p-4">
                        <i class="fas fa-truck fa-2x mb-3 text-primary"></i>
                        <h3 class="h5 mb-2">Free Shipping</h3>
                        <p>On orders over $50</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="p-4">
                        <i class="fas fa-undo-alt fa-2x mb-3 text-primary"></i>
                        <h3 class="h5 mb-2">30-Day Returns</h3>
                        <p>No questions asked</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="p-4">
                        <i class="fas fa-headset fa-2x mb-3 text-primary"></i>
                        <h3 class="h5 mb-2">24/7 Support</h3>
                        <p>Always online for you</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Newsletter -->
    <div class="container py-5 mt-4">
        <div class="row justify-content-center">
            <div class="col-lg-7">
                <div class="card" style="border: 1px solid rgba(255,0,64,0.3) !important; background: linear-gradient(135deg, #111 0%, #1a0008 100%) !important;">
                    <div class="card-body p-4 text-center">
                        <div style="font-family:'Share Tech Mono',monospace; font-size:0.7rem; letter-spacing:0.2em; color:var(--primary-color); text-transform:uppercase; margin-bottom:0.5rem;">&gt;&gt; INCOMING TRANSMISSION</div>
                        <h2 class="display-5 fw-bold mb-2">Join the Squad</h2>
                        <p style="font-family:'Rajdhani',sans-serif; color:#aaa; text-transform:uppercase; letter-spacing:0.08em; font-size:0.9rem; margin-bottom:1.5rem;">Get exclusive deals, new drops &amp; gaming news</p>
                        <div class="row g-2">
                            <div class="col-md-8">
                                <input type="email" class="form-control" placeholder="Enter your email address">
                            </div>
                            <div class="col-md-4">
                                <button class="btn btn-primary w-100"><i class="fas fa-bolt me-1"></i>Subscribe</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
