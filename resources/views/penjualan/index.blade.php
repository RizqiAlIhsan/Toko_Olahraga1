@extends('layouts.master')

@php
    use Illuminate\Support\Str;
@endphp

@section('content')
<div class="content-wrapper sales-hub-wrapper">
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2 align-items-center">
                <div class="col-sm-7">
                    <h1 class="mb-0">Ruang Penjualan</h1>
                    <p class="text-muted mb-0">Kelola transaksi dan eksplor produk dengan kontrol interaktif.</p>
                </div>
                <div class="col-sm-5 text-sm-right mt-3 mt-sm-0">
                    <a href="{{ route('penjualan.cart') }}" class="btn btn-primary btn-sm">
                        <i class="fas fa-shopping-basket mr-1"></i> Lihat Keranjang
                    </a>
                    <a href="{{ route('barangs.index') }}" class="btn btn-outline-light btn-sm ml-2">Kelola Barang</a>
                </div>
            </div>
        </div>
    </section>

    <section class="content">
        <div class="container-fluid">
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
            @endif
            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    {{ session('error') }}
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
            @endif

            <div class="row sales-metrics-row">
                <div class="col-md-4 mb-3 mb-md-0">
                    <div class="metric-card">
                        <div>
                            <p class="metric-label">Keranjang Aktif</p>
                            <h3 class="metric-value">{{ $cartCount }} item</h3>
                            <span class="metric-subtitle">Total sementara Rp{{ number_format($cartTotal, 0, ',', '.') }}</span>
                        </div>
                        <span class="metric-icon text-primary"><i class="fas fa-shopping-cart"></i></span>
                    </div>
                </div>
                <div class="col-md-4 mb-3 mb-md-0">
                    <div class="metric-card">
                        <div>
                            <p class="metric-label">Produk Ready</p>
                            <h3 class="metric-value">{{ $stats['totalProduk'] }}</h3>
                            <span class="metric-subtitle">{{ $stats['kategoriAktif'] }} kategori aktif</span>
                        </div>
                            <span class="metric-icon text-info"><i class="fas fa-box-open"></i></span>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="metric-card">
                       
                       
                    </div>
                </div>
            </div>

            <div class="sales-toolbar card card-body mb-4">
                <div class="row align-items-center">
                    <div class="col-lg-4 mb-3 mb-lg-0">
                        <label class="toolbar-label">Cari Produk</label>
                        <div class="input-icon">
                            <i class="fas fa-search"></i>
                            <input type="text" id="productSearch" class="form-control" placeholder="Cari nama atau deskripsi...">
                        </div>
                    </div>
                    <div class="col-lg-4 mb-3 mb-lg-0">
                        <label class="toolbar-label">Rentang Harga (maks)</label>
                        <div class="d-flex align-items-center">
                            <input type="range"
                                   id="priceRange"
                                   class="custom-range"
                                   min="{{ $priceMin }}"
                                   max="{{ max($priceMax, 1) }}"
                                   value="{{ max($priceMax, 1) }}">
                            <span class="price-range-value ml-3" id="priceRangeValue">Rp{{ number_format($priceMax, 0, ',', '.') }}</span>
                        </div>
                    </div>
                    <div class="col-lg-4">
                        <label class="toolbar-label">Urutkan</label>
                        <select id="sortSelect" class="form-control">
                            <option value="newest">Terbaru</option>
                            <option value="price-asc">Harga Terendah</option>
                            <option value="price-desc">Harga Tertinggi</option>
                            <option value="stock-desc">Stok Terbanyak</option>
                        </select>
                    </div>
                </div>
                <div class="row mt-3 align-items-center">
                    <div class="col-lg-10">
                        <div class="category-filter">
                            <button class="filter-chip active" data-category-filter="all">Semua</button>
                            @foreach($categories as $category)
                                <button class="filter-chip" data-category-filter="{{ Str::lower($category) }}">{{ $category }}</button>
                            @endforeach
                        </div>
                    </div>
                    <div class="col-lg-2 text-lg-right mt-3 mt-lg-0">
                        <span class="badge badge-secondary px-3 py-2">Terlihat: <span id="productCount">{{ $barangs->count() }}</span></span>
                    </div>
                </div>
            </div>

            <div class="card product-catalog-card">
                <div class="card-header d-flex justify-content-between align-items-center flex-wrap">
                    <h3 class="card-title mb-0"><i class="fas fa-box mr-2"></i>Katalog Interaktif</h3>
                    <button class="btn btn-outline-light btn-sm mt-2 mt-sm-0" id="resetFilters"><i class="fas fa-undo mr-1"></i>Reset Filter</button>
                </div>
                <div class="card-body">
                    @if($barangs->count() > 0)
                        <div class="row" id="productGrid">
                            @foreach($barangs as $barang)
                                <div class="col-xl-3 col-lg-4 col-md-6 mb-4 product-card-wrapper"
                                     data-name="{{ Str::lower($barang->nama) }} {{ Str::lower($barang->deskripsi ?? '') }}"
                                     data-category="{{ Str::lower($barang->kategori ?? 'lainnya') }}"
                                     data-price="{{ $barang->harga }}"
                                     data-updated="{{ optional($barang->updated_at)->timestamp ?? optional($barang->created_at)->timestamp ?? now()->timestamp }}"
                                     data-stock="{{ $barang->stok }}">
                                    <div class="product-card h-100 d-flex flex-column">
                                        <div class="product-card-image">
                                            <img src="{{ $barang->image_url }}" alt="{{ $barang->nama }}">
                                           
                                            <div class="product-card-actions-top">
                                                <button type="button"
                                                        class="btn btn-outline-light btn-xs"
                                                        data-quick-view
                                                        data-name="{{ $barang->nama }}"
                                                        data-category="{{ $barang->kategori ?? 'Tanpa Kategori' }}"
                                                        data-price="{{ $barang->harga }}"
                                                        data-stock="{{ $barang->stok }}"
                                                        data-description="{{ e($barang->deskripsi ?? 'Belum ada deskripsi produk.') }}"
                                                        data-image="{{ $barang->image_url }}"
                                                        data-url="{{ route('barangs.show', $barang) }}">
                                                    <i class="fas fa-eye"></i>
                                                </button>
                                            </div>
                                        </div>
                                        <div class="product-card-body flex-grow-1 d-flex flex-column">
                                            <div class="product-meta">
                                                <span class="product-category"><i class="fas fa-tag mr-1"></i>{{ $barang->kategori ?? 'Tanpa Kategori' }}</span>
                                                <span class="product-stock">
                                                    @if($barang->stok <= 0)
                                                        <span class="badge badge-danger">Habis</span>
                                                    @else
                                                        <span class="badge badge-success">{{ $barang->stok }} stok</span>
                                                    @endif
                                                </span>
                                            </div>
                                            <h5 class="product-title">{{ Str::limit($barang->nama, 32) }}</h5>
                                            <p class="product-description flex-grow-1">{{ Str::limit($barang->deskripsi ?? 'Tidak ada deskripsi', 64) }}</p>
                                            <div class="product-price mb-2">Rp{{ number_format($barang->harga, 0, ',', '.') }}</div>
                                            <form action="{{ route('penjualan.addToCart', $barang->id) }}" method="POST" class="product-form mt-auto">
                                                @csrf
                                                <div class="quantity-stepper" data-qty-wrapper>

                                                    <input type="number"
                                                           name="jumlah"
                                                           class="form-control qty-input"
                                                           value="1"
                                                           min="1"
                                                           max="{{ $barang->stok }}"
                                                           required>
                                                            <button type="button" class="btn-stepper" data-qty-plus>+</button>
                                                           <button type="button" class="btn-stepper" data-qty-minus>- </button>

                                                </div>
                                                <button type="submit" class="btn btn-primary btn-block btn-cart" {{ $barang->stok < 1 ? 'disabled' : '' }}>
                                                    <i class="fas fa-cart-plus mr-1"></i> Tambah
                                                </button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                        @if($barangs->hasPages())
                        <div class="mt-4 d-flex justify-content-center">
                            {{ $barangs->links() }}
                        </div>
                        @endif
                    @else
                        <div class="text-center py-5">
                            <i class="fas fa-box-open fa-3x text-muted mb-3"></i>
                            <h5 class="text-muted">Produk belum tersedia</h5>
                            <p class="text-muted">Tambahkan barang terlebih dahulu untuk mulai berjualan.</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </section>
</div>

<!-- Quick View Modal -->
<div class="modal fade" id="quickViewModal" tabindex="-1" role="dialog" aria-labelledby="quickViewLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-body p-0">
                <div class="row no-gutters">
                    <div class="col-md-5">
                        <div class="quick-view-image h-100">
                            <img src="" alt="Preview" id="quickViewImage">
                        </div>
                    </div>
                    <div class="col-md-7">
                        <div class="quick-view-content p-4">
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                            <h4 id="quickViewTitle"></h4>
                            <p class="text-muted mb-2" id="quickViewCategory"></p>
                            <h3 class="quick-view-price mb-2" id="quickViewPrice"></h3>
                            <span class="badge badge-info mb-3" id="quickViewStock"></span>
                            <p id="quickViewDescription"></p>
                            <div class="mt-4">
                                <a href="#" target="_blank" id="quickViewDetailLink" class="btn btn-outline-dark btn-sm mr-2">Lihat Detail</a>
                                <button type="button" class="btn btn-primary btn-sm" data-dismiss="modal">Tutup</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    var searchInput = document.getElementById('productSearch');
    var priceRange = document.getElementById('priceRange');
    var priceRangeValue = document.getElementById('priceRangeValue');
    var sortSelect = document.getElementById('sortSelect');
    var productGrid = document.getElementById('productGrid');
    var categoryButtons = document.querySelectorAll('[data-category-filter]');
    var productCards = Array.prototype.slice.call(document.querySelectorAll('.product-card-wrapper'));
    var productCountLabel = document.getElementById('productCount');
    var resetFiltersButton = document.getElementById('resetFilters');
    var activeCategory = 'all';
    var formatter = new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', minimumFractionDigits: 0 });

    function formatCurrency(value) {
        if (!value && value !== 0) return 'Rp0';
        return formatter.format(value);
    }

    function applyFilters() {
        if (!productCards.length) return;
        var term = (searchInput.value || '').toLowerCase().trim();
        var maxPrice = parseInt(priceRange.value || priceRange.max || 0, 10);
        var visible = 0;

        productCards.forEach(function (card) {
            var name = card.dataset.name || '';
            var category = card.dataset.category || '';
            var price = parseInt(card.dataset.price || 0, 10);
            var matchesSearch = term.length === 0 || name.indexOf(term) !== -1;
            var matchesCategory = activeCategory === 'all' || category === activeCategory;
            var matchesPrice = price <= maxPrice;
            var shouldShow = matchesSearch && matchesCategory && matchesPrice;

            card.style.display = shouldShow ? '' : 'none';
            if (shouldShow) visible += 1;
        });

        if (productCountLabel) {
            productCountLabel.textContent = visible;
        }
    }

    function sortCards(criteria) {
        if (!productGrid) return;
        var sorted = productCards.slice();
        sorted.sort(function (a, b) {
            var priceA = parseInt(a.dataset.price || 0, 10);
            var priceB = parseInt(b.dataset.price || 0, 10);
            var stockA = parseInt(a.dataset.stock || 0, 10);
            var stockB = parseInt(b.dataset.stock || 0, 10);
            var updatedA = parseInt(a.dataset.updated || 0, 10);
            var updatedB = parseInt(b.dataset.updated || 0, 10);

            switch (criteria) {
                case 'price-asc':
                    return priceA - priceB;
                case 'price-desc':
                    return priceB - priceA;
                case 'stock-desc':
                    return stockB - stockA;
                case 'newest':
                default:
                    return updatedB - updatedA;
            }
        });

        sorted.forEach(function (card) {
            productGrid.appendChild(card);
        });
    }

    if (priceRange && priceRangeValue) {
        priceRange.addEventListener('input', function () {
            priceRangeValue.textContent = formatCurrency(priceRange.value);
            applyFilters();
        });
        priceRangeValue.textContent = formatCurrency(priceRange.value || priceRange.max);
    }

    if (searchInput) {
        searchInput.addEventListener('input', function () {
            applyFilters();
        });
    }

    if (categoryButtons.length) {
        categoryButtons.forEach(function (button) {
            button.addEventListener('click', function () {
                categoryButtons.forEach(function (btn) {
                    btn.classList.remove('active');
                });
                this.classList.add('active');
                activeCategory = this.dataset.categoryFilter || 'all';
                applyFilters();
            });
        });
    }

    if (resetFiltersButton) {
        resetFiltersButton.addEventListener('click', function () {
            activeCategory = 'all';
            if (searchInput) searchInput.value = '';
            if (priceRange) {
                priceRange.value = priceRange.max;
                priceRangeValue.textContent = formatCurrency(priceRange.value);
            }
            categoryButtons.forEach(function (btn) { btn.classList.remove('active'); });
            var allButton = document.querySelector('[data-category-filter="all"]');
            if (allButton) allButton.classList.add('active');
            applyFilters();
        });
    }

    if (sortSelect) {
        sortSelect.addEventListener('change', function () {
            sortCards(this.value);
        });
    }

    document.querySelectorAll('[data-qty-wrapper]').forEach(function (wrapper) {
        var input = wrapper.querySelector('.qty-input');
        var minus = wrapper.querySelector('[data-qty-minus]');
        var plus = wrapper.querySelector('[data-qty-plus]');
        if (!input) return;

        var min = parseInt(input.min || 1, 10);
        var max = parseInt(input.max || 999, 10);

        function clamp(value) {
            return Math.min(Math.max(value, min), max);
        }

        if (minus) {
            minus.addEventListener('click', function () {
                input.value = clamp(parseInt(input.value || 0, 10) - 1);
            });
        }

        if (plus) {
            plus.addEventListener('click', function () {
                input.value = clamp(parseInt(input.value || 0, 10) + 1);
            });
        }
    });

    document.querySelectorAll('[data-quick-view]').forEach(function (button) {
        button.addEventListener('click', function () {
            var dataset = this.dataset;
            document.getElementById('quickViewTitle').textContent = dataset.name || 'Produk';
            document.getElementById('quickViewCategory').textContent = dataset.category || 'Tanpa kategori';
            document.getElementById('quickViewPrice').textContent = formatCurrency(dataset.price || 0);
            document.getElementById('quickViewStock').textContent = (dataset.stock || 0) + ' stok tersedia';
            document.getElementById('quickViewDescription').textContent = dataset.description || 'Belum ada deskripsi.';
            document.getElementById('quickViewImage').src = dataset.image || '{{ asset('assets/img/default-150x150.png') }}';
            document.getElementById('quickViewDetailLink').href = dataset.url || '#';
            $('#quickViewModal').modal('show');
        });
    });

    applyFilters();
    sortCards(sortSelect ? sortSelect.value : 'newest');
});
</script>
@endpush

@push('styles')
<style>
.sales-hub-wrapper {
    background: radial-gradient(circle at top, var(--mono-graphite, #1e1e1e), var(--mono-black, #050505));
}
.sales-metrics-row .metric-card {
    background: rgba(255, 255, 255, 0.03);
    border: 1px solid rgba(243, 0, 0, 0.06);
    border-radius: 16px;
    padding: 20px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    height: 100%;
}
.metric-label {
    text-transform: uppercase;
    letter-spacing: 0.08em;
    font-size: 12px;
    color: var(--text-secondary, #575757);
    margin-bottom: 6px;
}
.metric-value {
    font-size: 28px;
    margin-bottom: 6px;
    color: #fff;
}
.metric-subtitle {
    font-size: 13px;
    color: var(--text-secondary, #b3b3b3);
}
.metric-icon {
    font-size: 32px;
    opacity: 0.7;
}
.sales-toolbar {
    background: rgba(255, 255, 255, 0.02);
    border: 1px solid rgba(255, 255, 255, 0.05);
    border-radius: 16px;
}
.input-icon {
    position: relative;
}
.input-icon i {
    position: absolute;
    top: 50%;
    left: 12px;
    transform: translateY(-50%);
    color: #888;
}
.input-icon .form-control {
    padding-left: 38px;
    background: rgba(255, 255, 255, 0.02);
    border-color: rgba(255, 255, 255, 0.08);
    color: #fff;
}
.toolbar-label {
    font-size: 13px;
    text-transform: uppercase;
    letter-spacing: 0.08em;
    color: var(--text-secondary, #b3b3b3);
}
.category-filter {
    display: flex;
    flex-wrap: wrap;
    gap: 8px;
}
.filter-chip {
    border: 1px solid rgba(255, 255, 255, 0.05);
    background: transparent;
    color: #fff;
    padding: 6px 16px;
    border-radius: 999px;
    cursor: pointer;
    transition: all 0.2s ease;
    font-size: 13px;
}
.filter-chip.active,
.filter-chip:hover {
    background: var(--navy-accent, #1f3a5f);
    border-color: var(--navy-accent, #1f3a5f);
}
.product-catalog-card {
    background: rgba(0, 0, 0, 0.35);
    border: 1px solid rgba(255, 255, 255, 0.05);
    border-radius: 18px;
}
.product-card {
    background: rgba(255, 255, 255, 0.02);
    border: 1px solid rgba(255, 255, 255, 0.05);
    border-radius: 16px;
    overflow: hidden;
    transition: transform 0.2s ease, border-color 0.2s ease;
}
.product-card:hover {
    transform: translateY(-6px);
    border-color: var(--navy-accent, #1f3a5f);
}
.product-card-image {
    position: relative;
    height: 180px;
    overflow: hidden;
    background: #000;
}
.product-card-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.3s ease;
}
.product-card:hover .product-card-image img {
    transform: scale(1.05);
}
.product-card-actions-top {
    position: absolute;
    top: 8px;
    right: 8px;
    display: flex;
    gap: 6px;
}
.product-card-actions-top .btn {
    border-radius: 999px;
    padding: 4px 8px;
}
.product-badge {
    position: absolute;
    bottom: 10px;
    left: 10px;
    padding: 4px 10px;
    border-radius: 999px;
    font-size: 12px;
}
.product-card-body {
    padding: 16px;
}
.product-meta {
    display: flex;
    justify-content: space-between;
    align-items: center;
    font-size: 12px;
    margin-bottom: 8px;
    color: var(--text-secondary, #b3b3b3);
}
.product-title {
    color: #fff;
    font-size: 16px;
    margin-bottom: 6px;
}
.product-description {
    color: var(--text-secondary, #b3b3b3);
    font-size: 13px;
    margin-bottom: 12px;
}
.product-price {
    font-size: 18px;
    font-weight: 600;
    color: #fff;
}
.product-form .btn-cart {
    border-radius: 12px;
    margin-top: 10px;
}
.quantity-stepper {
    display: flex;
    align-items: center;
    border: 1px solid rgba(255, 255, 255, 0.08);
    border-radius: 12px;
    overflow: hidden;
}
.quantity-stepper .btn-stepper {
    background: transparent;
    border: none;
    color: #fff;
    width: 38px;
    height: 38px;
    font-size: 18px;
}
.quantity-stepper .qty-input {
    border: none;
    text-align: center;
    background: transparent;
    color: #fff;
}
.quick-view-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    border-top-left-radius: 8px;
    border-bottom-left-radius: 8px;
}
.quick-view-content {
    position: relative;
}
.quick-view-price {
    color: var(--navy-highlight, #2f4d73);
}
.custom-range::-webkit-slider-thumb {
    background: var(--navy-accent, #ffffff);
}
@media (max-width: 768px) {
    .metric-card {
        margin-bottom: 12px;
    }
    .product-card-image {
        height: 160px;
    }
}
</style>
@endpush

