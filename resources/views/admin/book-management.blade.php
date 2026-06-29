@extends('base.base')

@section('content')
    {{-- Tabs --}}
    <ul class="nav catalog-tabs mb-4">
        <li class="nav-item">
            <a class="nav-link" href="{{ route('admin.dashboard') }}"><i class="fas fa-chart-line me-2"></i>Dashboard</a>
        </li>
        <li class="nav-item">
            <a class="nav-link active" href="{{ route('admin.book-management') }}"><i
                    class="fas fa-book-open-reader me-2"></i>Book Management</a>
        </li>
        <li class="nav-item">
            <a class="nav-link" href="{{ route('admin.loan-transactions') }}"><i
                    class="fas fa-arrow-right-arrow-left me-2"></i>Loan Transactions</a>
        </li>
    </ul>

    <form method="GET" action="{{ route('admin.book-management') }}">
        <div class="row g-3 align-items-center mb-4">
            {{-- Search --}}
            <div class="col-12 col-lg-4">
                <div class="search-box h-100">
                    <i class="fa-solid fa-magnifying-glass search-icon"></i>

                    <input type="text" name="search" value="{{ request('search') }}" class="form-control search-input"
                        placeholder="Search books by title or author…" autocomplete="off"
                        onkeydown="if(event.key === 'Enter') this.form.submit()">
                </div>
            </div>

            {{-- Category --}}
            <div class="col-12 col-lg-2">
                <select name="category" class="category-input form-select filter-control" onchange="this.form.submit()">
                    <option value="">All Genres</option>

                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}" {{ request('category') == $category->id ? 'selected' : '' }}>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            {{-- Status --}}
            <div class="col-12 col-lg-2">
                <select name="status" class="status-input form-select filter-control" onchange="this.form.submit()">
                    <option value="">All Status</option>
                    <option value="available" {{ request('status') == 'available' ? 'selected' : '' }}>Available</option>
                    <option value="limited" {{ request('status') == 'limited' ? 'selected' : '' }}>Limited</option>
                    <option value="out_of_stock" {{ request('status') == 'out_of_stock' ? 'selected' : '' }}>Out of Stock
                    </option>
                </select>
            </div>

            <div class="col-12 col-lg-1">
                <a href="{{ route('admin.book-management') }}"
                    class="btn button-light filter-control d-flex align-items-center justify-content-center">
                    Reset
                </a>
            </div>

            {{-- Right Buttons --}}
            <div class="col">
                <div class="d-flex justify-content-lg-end gap-3">
                    <a href="{{ route('admin.manage-genres') }}" class="btn button-secondary">
                        <i class="fa-solid fa-table-cells-large me-2"></i>
                        Manage Genres
                    </a>

                    <a href="{{ route('admin.add-book') }}" class="btn button-primary">
                        <i class="fa-solid fa-plus me-2"></i>
                        Add New Book
                    </a>
                </div>
            </div>
        </div>
    </form>

    <div class="loan-history-card mt-4">
        <div class="table-responsive">
            <table class="table loan-table mb-0">
                <thead>
                    <tr>
                        <th class="fw-semibold text-secondary">ISBN</th>
                        <th class="fw-semibold text-secondary" style="width: 30%">Book Details</th>
                        <th class="fw-semibold text-secondary">Genre</th>
                        <th class="fw-semibold text-secondary">Total Stock</th>
                        <th class="fw-semibold text-secondary">Status</th>
                        <th class="fw-semibold text-secondary">Actions</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($books as $book)
                        <tr>
                            <td class="fw-semibold" style="font-family: 'Inconsolata', monospace;">{{ $book->isbn }}</td>

                            <td>
                                <div class="d-flex align-items-center gap-3">
                                    @if ($book->cover_image)
                                        @php
                                            $coverImage = filter_var($book->cover_image, FILTER_VALIDATE_URL)
                                                ? $book->cover_image
                                                : asset('books/' . $book->cover_image);
                                        @endphp

                                        <img src="{{ $coverImage }}" alt="{{ $book->title }}" class="book-cover">
                                    @else
                                        <div class="cover-placeholder">
                                            <i class="fa-solid fa-book-open"></i>
                                        </div>
                                    @endif

                                    <div class="book-info flex-grow-1">
                                        <h5 class="fw-bold m-0 book-title" style="color: #03346E;">{{ $book->title }}</h5>
                                        <p class="text-secondary m-0">{{ $book->author }}</p>
                                    </div>
                                </div>
                            </td>

                            <td><span
                                    class="badge rounded-pill text-secondary border border-secondary 
                                    px-3 py-2">{{ $book->category->name }}</span>
                            </td>

                            <td>{{ $book->total_stock }}</td>

                            <td>
                                @if ($book->available_stock == 0)
                                    <span class="badge rounded-pill text-danger border border-danger px-3 py-2">
                                        Out of Stock ({{ $book->available_stock }})
                                    </span>
                                @elseif ($book->available_stock == 1)
                                    <span class="badge rounded-pill text-warning border border-warning px-3 py-2">
                                        Limited ({{ $book->available_stock }})
                                    </span>
                                @else
                                    <span class="badge rounded-pill text-success border border-success px-3 py-2">
                                        Available ({{ $book->available_stock }})
                                    </span>
                                @endif
                            </td>

                            <td>
                                <a href="{{ route('admin.edit-book-details', $book->id) }}" class="btn btn-sm btn-warning">
                                    <i class="fas fa-edit"></i>
                                </a>

                                <form action="{{ route('admin.delete-book', $book->id) }}" method="POST" class="d-inline"
                                    onsubmit="return confirm('Are you sure you want to delete this book?')">
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit" class="btn btn-sm btn-danger">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="12" class="text-center text-muted py-5">
                                No collections found.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="pagination-wrapper">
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
    </div>

    <style>
        .search-box {
            position: relative;
        }

        .search-input {
            padding: 14px 14px 14px 48px;
        }

        .search-input:focus,
        .category-input:focus,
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

        .search-icon {
            position: absolute;
            left: 20px;
            top: 50%;
            transform: translateY(-50%);
            color: #9ca3af;
        }

        .loan-history-card {
            border-radius: 20px;
            overflow: hidden;
            border: 1px solid #eef0f2;
            box-shadow: 0 1px 3px rgba(0, 0, 0, .04);
        }

        .loan-table thead th {
            background: #f8f9fb;
            font-size: .9rem;
            text-transform: uppercase;
            letter-spacing: 1px;
            padding: 12px 24px;
        }

        .loan-table tbody td {
            padding: 12px 24px;
            vertical-align: middle;
        }

        .book-cover {
            width: 60px;
            height: 85px;
            object-fit: cover;
            border-radius: 10px;
            border: 1px solid #e9ecef;
            flex-shrink: 0;
        }

        .cover-placeholder {
            width: 60px;
            height: 85px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(135deg, #03346E 0%, #0f9b8e 100%);
        }

        .cover-placeholder i {
            font-size: 1.5rem;
            color: rgba(255, 255, 255, .35);
        }

        .book-info {
            min-width: 180px;
        }

        .book-title {
            display: block;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;

            display: -webkit-box;
            -webkit-line-clamp: 1;
            -webkit-box-orient: vertical;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: normal;
        }

        .pagination-wrapper {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 12px 24px;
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
