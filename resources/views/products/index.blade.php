@extends('layouts.app')

@section('title', 'All Products — NEXUS GAMING')

@section('content')
    <!-- Page Header -->
    <div class="bg-primary text-white py-5 mb-5">
        <div class="container">
            <div class="row">
                <div class="col-lg-8 mx-auto text-center">
                    <div style="font-family:'Share Tech Mono',monospace; font-size:0.7rem; letter-spacing:0.2em; color:var(--primary-color); text-transform:uppercase; margin-bottom:0.5rem;">&gt;&gt; PRODUCT DATABASE</div>
                    <h1 class="display-1 fw-bold mb-3">GEAR UP</h1>
                    <p class="lead">Browse our arsenal of high-performance gaming hardware</p>
                </div>
            </div>
        </div>
    </div>

    <div class="container py-4">
        <!-- Controls -->
        <div class="row mb-4">
            <div class="col-12">
                <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
                    <div class="d-flex align-items-center gap-2">
                        <label style="font-family:'Rajdhani',sans-serif; font-weight:700; text-transform:uppercase; letter-spacing:0.08em; font-size:0.85rem; color:#aaa;">Show:</label>
                        <select id="perPage" class="form-select w-auto" onchange="changePerPage()" style="font-size:0.85rem; min-width:70px;">
                            <option value="12" {{ request('perPage') == 12 ? 'selected' : '' }}>12</option>
                            <option value="24" {{ request('perPage') == 24 ? 'selected' : '' }}>24</option>
                            <option value="36" {{ request('perPage') == 36 ? 'selected' : '' }}>36</option>
                            <option value="48" {{ request('perPage') == 48 ? 'selected' : '' }}>48</option>
                        </select>
                        <span style="font-family:'Rajdhani',sans-serif; font-size:0.85rem; text-transform:uppercase; letter-spacing:0.05em; color:#666;">per page</span>
                    </div>
                    <div style="font-family:'Share Tech Mono',monospace; font-size:0.75rem; color:#555; letter-spacing:0.05em;">
                        [ {{ $products->firstItem() }} – {{ $products->lastItem() }} ] / {{ $products->total() }} ITEMS
                    </div>
                </div>
            </div>
        </div>

        <!-- Products Grid -->
        <div class="row g-4">
            @forelse($products as $product)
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
                                 onerror="this.parentElement.innerHTML='<div class=\'product-image-placeholder\' style=\'height:180px;\'><div class=\'text-center\' style=\'position:relative;z-index:1;\'><i class=\'fas fa-microchip fa-3x mb-2\'></i><p class=\'mb-0\'>Product Image</p></div></div>'">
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
                            @if($product->stock > 0 && $product->stock < 10)
                                <div class="mt-2">
                                    <small class="text-warning fw-bold" style="font-family:'Share Tech Mono',monospace; font-size:0.7rem;">
                                        <i class="fas fa-exclamation-triangle me-1"></i>Only {{ $product->stock }} left!
                                    </small>
                                </div>
                            @endif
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
                        <h5 style="font-family:'Orbitron',sans-serif; text-transform:uppercase; font-size:0.9rem;">No products in database</h5>
                        <p class="mb-0" style="font-family:'Rajdhani',sans-serif;">New stock incoming soon. Stand by.</p>
                    </div>
                </div>
            @endforelse
        </div>

        <!-- Pagination -->
        <div class="row mt-5">
            <div class="col-12">
                <div class="d-flex justify-content-center">
                    @if ($products->hasPages())
                        <nav aria-label="Page navigation">
                            <ul class="pagination">
                                @if ($products->onFirstPage())
                                    <li class="page-item disabled">
                                        <span class="page-link"><i class="fas fa-chevron-left"></i> Prev</span>
                                    </li>
                                @else
                                    <li class="page-item">
                                        <a class="page-link" href="{{ $products->previousPageUrl() }}" rel="prev">
                                            <i class="fas fa-chevron-left"></i> Prev
                                        </a>
                                    </li>
                                @endif

                                @php
                                    $start = max(1, $products->currentPage() - 2);
                                    $end = min($products->lastPage(), $products->currentPage() + 2);
                                    if ($start > 1) {
                                        echo '<li class="page-item"><a class="page-link" href="' . $products->url(1) . '">1</a></li>';
                                        if ($start > 2) { echo '<li class="page-item disabled"><span class="page-link">...</span></li>'; }
                                    }
                                    for ($i = $start; $i <= $end; $i++) {
                                        if ($i == $products->currentPage()) {
                                            echo '<li class="page-item active"><span class="page-link">' . $i . '</span></li>';
                                        } else {
                                            echo '<li class="page-item"><a class="page-link" href="' . $products->url($i) . '">' . $i . '</a></li>';
                                        }
                                    }
                                    if ($end < $products->lastPage()) {
                                        if ($end < $products->lastPage() - 1) { echo '<li class="page-item disabled"><span class="page-link">...</span></li>'; }
                                        echo '<li class="page-item"><a class="page-link" href="' . $products->url($products->lastPage()) . '">' . $products->lastPage() . '</a></li>';
                                    }
                                @endphp

                                @if ($products->hasMorePages())
                                    <li class="page-item">
                                        <a class="page-link" href="{{ $products->nextPageUrl() }}" rel="next">
                                            Next <i class="fas fa-chevron-right"></i>
                                        </a>
                                    </li>
                                @else
                                    <li class="page-item disabled">
                                        <span class="page-link">Next <i class="fas fa-chevron-right"></i></span>
                                    </li>
                                @endif
                            </ul>
                        </nav>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    function changePerPage() {
        let perPage = document.getElementById('perPage').value;
        let url = new URL(window.location.href);
        url.searchParams.set('perPage', perPage);
        url.searchParams.set('page', 1);
        window.location.href = url.toString();
    }
</script>
@endpush
