@extends('layouts.app')

@section('title', $product->name . ' — NEXUS GAMING')

@section('content')
    <div class="container py-5">
        <!-- Breadcrumb -->
        <div class="mb-4" style="font-family:'Share Tech Mono',monospace; font-size:0.75rem; color:#555; letter-spacing:0.05em;">
            <a href="{{ route('home') }}" style="color:#555; text-decoration:none;">&gt; HOME</a>
            <span class="mx-2">/</span>
            <a href="{{ route('products.index') }}" style="color:#555; text-decoration:none;">&gt; PRODUCTS</a>
            <span class="mx-2">/</span>
            <span style="color:var(--primary-color);">&gt; {{ strtoupper($product->name) }}</span>
        </div>

        <div class="row g-4">
            <div class="col-md-6">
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
                <div class="card overflow-hidden" style="border: 1px solid rgba(255,0,64,0.2) !important;">
                    <img src="{{ asset('images/products/' . $imgFile . '.png') }}"
                         alt="{{ $product->name }}"
                         style="width:100%; height:350px; object-fit:cover; object-position:center; display:block; filter:brightness(0.95) contrast(1.05);"
                         onerror="this.parentElement.innerHTML='<div class=\'product-image-placeholder\' style=\'height:350px; border-radius:4px;\'><div class=\'text-center\' style=\'position:relative;z-index:1;\'><i class=\'fas fa-microchip\' style=\'font-size:6rem;color:var(--primary-color);filter:drop-shadow(0 0 20px rgba(255,0,64,0.6));\'></i><p class=\'text-muted mt-3\' style=\'font-family:Share Tech Mono,monospace;font-size:0.8rem;\'>Product Image</p></div></div>'">
                </div>
            </div>

            <div class="col-md-6">
                <div class="card h-100 p-4">
                    <div style="font-family:'Share Tech Mono',monospace; font-size:0.7rem; letter-spacing:0.15em; color:var(--primary-color); text-transform:uppercase; margin-bottom:0.75rem;">
                        &gt;&gt; PRODUCT SPECS
                    </div>
                    <h1 style="font-family:'Orbitron',sans-serif; font-size:1.2rem; font-weight:900; text-transform:uppercase; letter-spacing:0.05em; margin-bottom:1rem;">{{ $product->name }}</h1>

                    <div class="mb-3">
                        <span class="h2 text-primary" style="font-family:'Share Tech Mono',monospace; text-shadow: 0 0 15px rgba(255,0,64,0.5);">
                            ${{ number_format($product->price, 2) }}
                        </span>
                    </div>

                    <div class="mb-3 d-flex align-items-center gap-3">
                        <span class="badge bg-{{ $product->stock > 0 ? 'success' : 'danger' }}" style="font-family:'Share Tech Mono',monospace;">
                            {{ $product->stock > 0 ? 'IN STOCK' : 'OUT OF STOCK' }}
                        </span>
                        @if($product->stock > 0)
                            <span style="font-family:'Share Tech Mono',monospace; font-size:0.75rem; color:#666;">
                                {{ $product->stock }} units available
                            </span>
                        @endif
                    </div>

                    @if($product->stock > 0 && $product->stock < 10)
                        <div class="mb-3">
                            <small class="text-warning fw-bold" style="font-family:'Share Tech Mono',monospace; font-size:0.75rem;">
                                <i class="fas fa-exclamation-triangle me-1"></i>Only {{ $product->stock }} left — order soon!
                            </small>
                        </div>
                    @endif

                    <div class="mb-4">
                        <div style="font-family:'Rajdhani',sans-serif; font-weight:700; text-transform:uppercase; letter-spacing:0.1em; font-size:0.8rem; color:#666; margin-bottom:0.5rem;">
                            <i class="fas fa-list me-1" style="color:var(--primary-color);"></i>Description
                        </div>
                        <p style="font-family:'Rajdhani',sans-serif; color:#aaa; line-height:1.7; font-size:0.95rem;">{{ $product->description }}</p>
                    </div>

                    <div class="d-grid gap-2 mt-auto">
                        @if($product->stock > 0)
                            <button class="btn btn-primary btn-lg" onclick="addToCart('{{ $product->id }}', '{{ addslashes($product->name) }}', '{{ $product->price }}', '{{ $product->stock }}')">
                                <i class="fas fa-shopping-cart me-2"></i>Add to Cart
                            </button>
                        @else
                            <button class="btn btn-secondary btn-lg" disabled>
                                <i class="fas fa-times-circle me-2"></i>Out of Stock
                            </button>
                        @endif
                        <a href="{{ route('products.index') }}" class="btn btn-outline-primary">
                            <i class="fas fa-chevron-left me-1"></i>Continue Shopping
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
