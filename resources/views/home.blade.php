@extends('base.base')

@section('content')
    {{-- Tabs --}}
    <ul class="nav catalog-tabs mb-4">
        <li class="nav-item">
            <a class="nav-link active" href="{{ route('home') }}"><i class="fa-regular fa-bookmark me-2"></i>Collection
                Catalog</a>
        </li>
        @auth
            <li class="nav-item">
                <a class="nav-link" href="{{ route('loan-history') }}"><i class="fas fa-history me-2"></i>Loan History</a>
            </li>
        @endauth
    </ul>

    {{-- Category filter pills --}}
    <div class="category-pills mb-4" id="categoryPills">
        <a href="{{ route('home', [
            'search' => request('search'),
            'sort' => request('sort'),
            'status' => request('status'),
        ]) }}"
            class="pill-btn px-3 py-2 {{ !request('category') ? 'active' : '' }}">
            All
        </a>

        @foreach ($categories as $category)
            <a href="{{ route('home', [
                'category' => $category->slug,
                'search' => request('search'),
                'sort' => request('sort'),
                'status' => request('status'),
            ]) }}"
                class="pill-btn px-3 py-2 {{ request('category') == $category->slug ? 'active' : '' }}">
                {{ $category->name }}
            </a>
        @endforeach
    </div>

    <div class="row g-3 align-items-stretch mb-4">
        {{-- Search --}}
        <div class="col-12 col-lg">
            <form method="GET" action="{{ route('home') }}" class="search-box h-100">

                <i class="fa-solid fa-magnifying-glass search-icon"></i>

                @if (request('category'))
                    <input type="hidden" name="category" value="{{ request('category') }}">
                @endif

                @if (request('status'))
                    <input type="hidden" name="status" value="{{ request('status') }}">
                @endif

                @if (request('sort'))
                    <input type="hidden" name="sort" value="{{ request('sort') }}">
                @endif

                <input type="text" name="search" value="{{ request('search') }}" class="form-control search-input"
                    placeholder="Search books by title or author…" autocomplete="off"
                    onkeydown="if(event.key === 'Enter') this.form.submit()">
            </form>
        </div>

        {{-- Filter --}}
        <div class="col-12 col-lg-auto">
            <form method="GET" action="{{ route('home') }}" class="d-flex flex-column flex-md-row gap-3 h-100">

                @if (request('search'))
                    <input type="hidden" name="search" value="{{ request('search') }}">
                @endif

                @if (request('category'))
                    <input type="hidden" name="category" value="{{ request('category') }}">
                @endif

                <select name="sort" class="sort-input form-select filter-control" onchange="this.form.submit()">
                    <option value="az" {{ request('sort') == 'az' ? 'selected' : '' }}>A → Z</option>
                    <option value="za" {{ request('sort') == 'za' ? 'selected' : '' }}>Z → A</option>
                    <option value="newest" {{ request('sort') == 'newest' ? 'selected' : '' }}>Newest</option>
                    <option value="oldest" {{ request('sort') == 'oldest' ? 'selected' : '' }}>Oldest</option>
                </select>

                <select name="status" class="status-input form-select filter-control" onchange="this.form.submit()">
                    <option value="">All Status</option>
                    <option value="available" {{ request('status') == 'available' ? 'selected' : '' }}>Available</option>
                    <option value="limited" {{ request('status') == 'limited' ? 'selected' : '' }}>Limited</option>
                    <option value="out_of_stock" {{ request('status') == 'out_of_stock' ? 'selected' : '' }}>Out of Stock
                    </option>
                </select>

                <a href="{{ route('home') }}"
                    class="btn button-light filter-control d-flex align-items-center justify-content-center">
                    Reset
                </a>
            </form>
        </div>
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

                        <p class="book-meta">Genre: <span>{{ $book->category->name }}</span></p>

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

    <div class="pagination-wrapper mt-4">
        <div class="text-secondary">
            Showing {{ $books->firstItem() ?? 0 }}
            to {{ $books->lastItem() ?? 0 }}
            of {{ $books->total() }} results
        </div>

        <div class="d-flex align-items-center gap-2">
            {{-- Previous --}}
            @if ($books->onFirstPage())
                <span class="pagination-btn disabled">&laquo;</span>
            @else
                <a href="{{ $books->previousPageUrl() }}" class="pagination-btn">
                    &laquo;
                </a>
            @endif

            {{-- Page Numbers --}}
            @foreach ($books->getUrlRange(1, $books->lastPage()) as $page => $url)
                @if ($page == $books->currentPage())
                    <span class="pagination-btn active">{{ $page }}</span>
                @else
                    <a href="{{ $url }}" class="pagination-btn">
                        {{ $page }}
                    </a>
                @endif
            @endforeach

            {{-- Next --}}
            @if ($books->hasMorePages())
                <a href="{{ $books->nextPageUrl() }}" class="pagination-btn">
                    &raquo;
                </a>
            @else
                <span class="pagination-btn disabled">&raquo;</span>
            @endif
        </div>
    </div>

    <style>
        .search-box {
            position: relative;
        }

        .search-input {
            padding: 14px 14px 14px 48px;
        }

        .search-input:focus,
        .sort-input:focus,
        .status-input:focus {
            box-shadow: none;
            border-color: #03346E;
        }

        .search-input,
        .filter-control {
            height: 50px;
            border-radius: 12px;
            border: 1px solid #e5e7eb;
        }

        .filter-control {
            min-width: 160px;
        }

        @media (max-width: 991.98px) {

            .filter-control {
                width: 100%;
                min-width: unset;
            }

            .button-light {
                width: 100%;
            }
        }

        .search-icon {
            position: absolute;
            left: 20px;
            top: 50%;
            transform: translateY(-50%);
            color: #9ca3af;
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

        .pill-btn,
        .pill-btn:hover,
        .pill-btn:focus,
        .pill-btn:active,
        .pill-btn:visited {
            text-decoration: none !important;
            outline: none !important;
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
            color: #0d6efd;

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

        .pagination-wrapper {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding-top: 12px;
            border-top: 1px solid #eef0f2;
        }

        .pagination-btn {
            min-width: 40px;
            height: 38px;
            display: flex;
            align-items: center;
            justify-content: center;

            border: 1px solid #dee2e6;
            border-radius: 8px;
            background: #fff;
            color: #495057;
            text-decoration: none;

            transition: all .15s ease;
        }

        .pagination-btn:hover {
            background: #f8f9fb;
            border-color: #adb5bd;
        }

        .pagination-btn.active {
            background: #0d6efd;
            border-color: #0d6efd;
            color: #fff;
            font-weight: 600;
        }

        .pagination-btn.disabled {
            opacity: .5;
            background: #fff;
        }

        @media (max-width: 768px) {
            .pagination-wrapper {
                flex-direction: column;
                gap: 12px;
                align-items: center;
            }
        }
    </style>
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
                showCloseButton: true,
                timer: 3000,
                timerProgressBar: true
            });
        </script>
    @endif
@endpush
