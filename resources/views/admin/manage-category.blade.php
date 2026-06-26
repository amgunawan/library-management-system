@extends('base.base')

@section('content')
    {{-- Back --}}
    <a href="{{ route('admin.book-management') }}" class="btn button-light px-3 py-2 mb-4">
        <i class="fa-solid fa-arrow-left me-2"></i>
        Back
    </a>

    <div class="edit-card p-4">
        <div class="d-flex align-items-center" style="color: #03346E;">
            <i class="fs-4 fas fa-table-cells-large me-3"></i>
            <h4 class="fw-bold mb-0">
                Manage Book Genres
            </h4>
        </div>

        <hr>

        <div class="row g-5">
            <div class="col-md-4">
                <div class="text-uppercase fw-semibold d-flex align-items-center gap-3 mb-4">
                    <i class="text-primary fas fa-tag" style="color: #374151;"></i>
                    <span style="letter-spacing: 1px;">Add New Genre</span>
                </div>
                <form action="{{ route('admin.add-genre') }}" method="POST">
                    @csrf
                    <input type="text" class="form-control mb-4" id="category" name="category"
                        placeholder="Example: Romance" value="{{ old('category') }}">
                    <button type="submit" class="btn button-primary w-100 px-4">
                        <i class="fas fa-plus-circle me-2"></i>
                        Add Genre
                    </button>
                </form>
            </div>

            <div class="col-md-8">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <div class="text-uppercase fw-semibold d-flex align-items-center gap-3">
                        <i class="text-primary fas fa-list" style="color: #374151;"></i>
                        <span style="letter-spacing: 1px;">Active Genres</span>
                    </div>

                    <span class="badge rounded-pill text-secondary border border-secondary px-3 py-2">{{ $totalGenres }}
                        Genres
                    </span>
                </div>

                <div class="genre-card">
                    <div class="table-responsive">
                        <table class="table genre-table mb-0">
                            <thead>
                                <tr>
                                    <th class="text-secondary fw-semibold">Genre</th>
                                    <th class="text-secondary fw-semibold">Book Registered</th>
                                    <th class="text-secondary fw-semibold">Actions</th>
                                </tr>
                            </thead>

                            <tbody>
                                @foreach ($categories as $category)
                                    <tr>
                                        <td>
                                            <form action="{{ route('admin.update-genre', $category->id) }}" method="POST"
                                                class="d-flex align-items-center gap-2">
                                                @csrf
                                                @method('PUT')

                                                <span class="genre-text">{{ $category->name }}</span>

                                                <input type="text" name="category" value="{{ $category->name }}"
                                                    class="form-control form-control-sm genre-input d-none"
                                                    style="max-width: 200px;">

                                                <button type="button" class="btn btn-sm btn-warning edit-btn">
                                                    <i class="fas fa-edit"></i>
                                                </button>

                                                <button type="submit" class="btn btn-sm btn-success save-btn d-none">
                                                    <i class="fas fa-check"></i>
                                                </button>
                                            </form>
                                        </td>
                                        <td>
                                            <span
                                                class="badge rounded-pill text-secondary border border-secondary px-3 py-2"><i
                                                    class="fas fa-book-open me-2"></i>{{ $category->books_count }}
                                                {{ $category->books_count == 1 ? 'book' : 'books' }}
                                            </span>
                                        </td>

                                        <td>
                                            <form action="{{ route('admin.delete-genre', $category->id) }}" method="POST"
                                                class="d-inline"
                                                onsubmit="return confirm('Are you sure you want to delete this genre?')">
                                                @csrf
                                                @method('DELETE')

                                                <button type="submit" class="btn btn-sm btn-danger">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <div class="pagination-wrapper">
                        <div class="text-secondary">
                            Showing {{ $categories->firstItem() ?? 0 }}
                            to {{ $categories->lastItem() ?? 0 }}
                            of {{ $categories->total() }} results
                        </div>

                        <div class="d-flex align-items-center gap-2">
                            {{-- Previous --}}
                            @if ($categories->onFirstPage())
                                <span class="pagination-btn disabled">&laquo;</span>
                            @else
                                <a href="{{ $categories->previousPageUrl() }}" class="pagination-btn">
                                    &laquo;
                                </a>
                            @endif

                            {{-- Page Numbers --}}
                            @foreach ($categories->getUrlRange(1, $categories->lastPage()) as $page => $url)
                                @if ($page == $categories->currentPage())
                                    <span class="pagination-btn active">{{ $page }}</span>
                                @else
                                    <a href="{{ $url }}" class="pagination-btn">
                                        {{ $page }}
                                    </a>
                                @endif
                            @endforeach

                            {{-- Next --}}
                            @if ($categories->hasMorePages())
                                <a href="{{ $categories->nextPageUrl() }}" class="pagination-btn">
                                    &raquo;
                                </a>
                            @else
                                <span class="pagination-btn disabled">&raquo;</span>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <style>
        .form-control:focus {
            box-shadow: none;
            border-color: #03346E;
        }

        .edit-card {
            background: #fff;
            border-radius: 16px;
            overflow: hidden;
            border: 1px solid #eef0f2;
            box-shadow: 0 1px 3px rgba(0, 0, 0, .04);
            height: 100%;
        }

        .text-title {
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .genre-card {
            border-radius: 20px;
            overflow: hidden;
            border: 1px solid #eef0f2;
            box-shadow: 0 1px 3px rgba(0, 0, 0, .04);
        }

        .genre-table thead th {
            background: #f8f9fb;
            font-size: .9rem;
            text-transform: uppercase;
            letter-spacing: 1px;
            padding: 12px 24px;
        }

        .genre-table tbody td {
            padding: 12px 24px;
            vertical-align: middle;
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

    <script>
        document.querySelectorAll('.edit-btn').forEach(btn => {
            btn.addEventListener('click', function() {
                let row = this.closest('form');

                row.querySelector('.genre-text').classList.add('d-none');
                row.querySelector('.genre-input').classList.remove('d-none');

                this.classList.add('d-none');
                row.querySelector('.save-btn').classList.remove('d-none');
            });
        });
    </script>
@endsection
