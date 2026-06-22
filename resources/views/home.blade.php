@extends('base.base')

@section('content')
    {{-- Tabs --}}
    <ul class="nav catalog-tabs mb-4">
        <li class="nav-item">
            <a class="nav-link active" href="{{ route('home') }}">Collection Catalog</a>
        </li>
        @auth
            <li class="nav-item">
                <a class="nav-link" href="{{ route('loan-history') }}">Loan History</a>
            </li>
        @endauth
    </ul>

    {{-- Search --}}
    <div class="search-box mb-4">
        <i class="fa-solid fa-magnifying-glass search-icon"></i>
        <input type="text" id="bookSearch" class="form-control search-input"
            placeholder="Search books by title or author…" autocomplete="off">
    </div>

    {{-- Category filter pills --}}
    <div class="category-pills mb-4" id="categoryPills">
        <button type="button" class="pill-btn active" data-category="all">All</button>
        @foreach ($categories as $category)
            <button type="button" class="pill-btn" data-category="{{ $category->slug }}">
                {{ $category->name }}
            </button>
        @endforeach
    </div>

    {{-- Book grid --}}
    <div class="row g-4" id="bookGrid">
        @forelse($books as $book)
            <div class="col-12 col-sm-6 col-lg-3 book-item" data-category="{{ $book->category->slug }}"
                data-title="{{ strtolower($book->title) }}" data-author="{{ strtolower($book->author) }}">
                <div class="book-card" onclick="window.location='{{ route('book.details', $book->id) }}'">
                    <div class="book-cover">
                        @if ($book->cover_url)
                            <img src="{{ $book->cover_url }}" alt="Book cover {{ $book->title }}" class="cover-image"
                                loading="lazy">
                        @else
                            <div class="cover-placeholder">
                                <i class="fa-solid fa-book-open"></i>
                            </div>
                        @endif

                        @php
                            $isFavorited = in_array($book->id, $favoriteBookIds ?? []);
                        @endphp

                        @auth
                            <form action="{{ route('wishlist.toggle') }}" method="POST" class="favorite-form">
                                @csrf

                                <input type="hidden" name="book_id" value="{{ $book->id }}">

                                <button type="submit" class="favorite-btn {{ $isFavorited ? 'active' : '' }}">
                                    <i class="{{ $isFavorited ? 'fa-solid' : 'fa-regular' }} fa-heart"></i>
                                </button>
                            </form>
                        @endauth
                    </div>

                    <div class="book-info">
                        <h3 class="book-title">{{ $book->title }}</h3>
                        <p class="book-author">{{ $book->author }}</p>

                        <p class="book-meta">Category: <span>{{ $book->category->name }}</span></p>

                        <hr>

                        <p class="book-meta">Availability</p>
                        @php
                            $stock = $book->available_stock;
                        @endphp

                        @if ($stock == 0)
                            <p class="stock text-danger">Out of Stock</p>
                        @elseif ($stock == 1)
                            <p class="stock text-warning">Limited ({{ $stock }})</p>
                        @else
                            <p class="stock text-success">Available ({{ $stock }})</p>
                        @endif
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12 text-center text-muted py-5">
                No books in the collection yet.
            </div>
        @endforelse
    </div>

    <div id="emptyState" class="text-center text-muted py-5 d-none">
        No results found.
    </div>

    <style>
        .search-box {
            position: relative;
        }

        .search-icon {
            position: absolute;
            left: 20px;
            top: 50%;
            transform: translateY(-50%);
            color: #9ca3af;
        }

        .search-input {
            padding: 14px 14px 14px 48px;
            border-radius: 12px;
            border: 1px solid #e5e7eb;
            font-size: 1rem;
        }

        .search-input:focus {
            box-shadow: none;
            border-color: #03346E;
        }

        .category-pills {
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
        }

        .pill-btn {
            border: none;
            background: #e9ecef;
            color: #374151;
            font-weight: 600;
            padding: 10px 22px;
            border-radius: 999px;
            font-size: 0.95rem;
            transition: background .15s ease, color .15s ease;
        }

        .pill-btn:hover {
            background: #dde1e6;
        }

        .pill-btn.active {
            background: #03346E;
            color: #fff;
        }

        .book-card {
            background: #fff;
            border-radius: 16px;
            cursor: pointer;
            overflow: hidden;
            border: 1px solid #eef0f2;
            box-shadow: 0 1px 3px rgba(0, 0, 0, .04);
            height: 100%;
            transition: transform .15s ease, box-shadow .15s ease;
        }

        .book-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 8px 20px rgba(0, 0, 0, .08);
        }

        .book-card:hover .book-title {
            color: rgb(9, 103, 217);

        }

        .book-cover {
            position: relative;
            height: 300px;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 15px;
            background: #fbfbfb;
        }

        .cover-image {
            max-width: 100%;
            max-height: 100%;
            width: auto;
            height: auto;
            object-fit: contain;
            display: block;
            border-radius: 8px;
            box-shadow: 0 6px 16px rgba(0, 0, 0, .15);
        }

        .cover-placeholder {
            width: 100%;
            height: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(135deg, #03346E 0%, #0f9b8e 100%);
        }

        .cover-placeholder i {
            font-size: 4rem;
            color: rgba(255, 255, 255, .35);
        }

        .favorite-btn {
            position: absolute;
            top: 16px;
            right: 16px;
            width: 40px;
            height: 40px;
            border-radius: 50%;
            border: none;
            background: rgba(255, 255, 255, .95);
            display: flex;
            align-items: center;
            justify-content: center;
            color: #6b7280;
            box-shadow: 0 1px 4px rgba(0, 0, 0, .15);
            transition: color .15s ease;
        }

        .favorite-btn:hover {
            color: #e11d48;
        }

        .favorite-btn.active i {
            color: #e11d48;
        }

        .book-info {
            padding: 18px 20px 22px;
        }

        .book-title {
            font-size: 1.15rem;
            font-weight: 700;
            margin-bottom: 4px;
            transition: color 0.2s ease;
        }

        .book-author {
            color: #9ca3af;
            font-size: .95rem;
            margin-bottom: 10px;
        }

        .book-meta {
            font-size: .92rem;
            color: #9ca3af;
            margin-bottom: 0;
        }

        .book-meta span {
            color: black;
            font-weight: 600;
        }

        .stock {
            font-size: 1.15rem;
            font-weight: 700;
            margin-bottom: 0;
        }

        .stock-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 10px;
            margin-top: 6px;
        }

        .btn-borrow {
            background: #03346E;
            color: #fff;
            border: none;
            padding: 8px 14px;
            border-radius: 10px;
            font-size: 0.85rem;
            font-weight: 600;
            transition: 0.2s ease;
        }

        .btn-borrow:hover {
            background: #02244d;
        }

        .btn-borrow:disabled {
            background: #cbd5e1;
        }
    </style>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const pills = document.querySelectorAll('.pill-btn');
            const items = document.querySelectorAll('.book-item');
            const searchInput = document.getElementById('bookSearch');
            const emptyState = document.getElementById('emptyState');
            let activeCategory = 'all';

            function applyFilter() {
                const keyword = searchInput.value.trim().toLowerCase();
                let visibleCount = 0;

                items.forEach(function(item) {
                    const matchesCategory = activeCategory === 'all' || item.dataset.category ===
                        activeCategory;
                    const matchesSearch = !keyword ||
                        item.dataset.title.includes(keyword) ||
                        item.dataset.author.includes(keyword);
                    const visible = matchesCategory && matchesSearch;
                    item.style.display = visible ? '' : 'none';
                    if (visible) visibleCount++;
                });

                emptyState.classList.toggle('d-none', visibleCount !== 0);
            }

            pills.forEach(function(pill) {
                pill.addEventListener('click', function() {
                    pills.forEach(function(p) {
                        p.classList.remove('active');
                    });
                    this.classList.add('active');
                    activeCategory = this.dataset.category;
                    applyFilter();
                });
            });

            searchInput.addEventListener('input', applyFilter);

            document.querySelectorAll('.favorite-form').forEach(form => {
                form.addEventListener('submit', function() {
                    const btn = this.querySelector('.favorite-btn');
                    const icon = btn.querySelector('i');

                    btn.classList.toggle('active');
                    icon.classList.toggle('fa-regular');
                    icon.classList.toggle('fa-solid');
                });
            });
        });
    </script>
@endsection


@push('scripts')
    @if (session('success'))
        <script>
            Swal.fire({
                toast: true,
                position: 'top-end',
                icon: 'success',
                title: "{{ session('success') }}",
                showConfirmButton: false,
                timer: 3000,
                timerProgressBar: true
            });
        </script>
    @endif
@endpush
