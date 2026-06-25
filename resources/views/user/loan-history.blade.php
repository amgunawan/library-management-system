@extends('base.base')

@section('content')
    {{-- Tabs --}}
    <ul class="nav catalog-tabs mb-4">
        <li class="nav-item">
            <a class="nav-link" href="{{ route('home') }}"><i class="fa-regular fa-bookmark me-2"></i>Collection Catalog</a>
        </li>
        @auth
            <li class="nav-item">
                <a class="nav-link active" href="{{ route('loan-history') }}"><i class="fas fa-history me-2"></i>Loan History</a>
            </li>
        @endauth
    </ul>

    <div class="row g-3">
        <div class="col-12 col-sm-6 col-lg-4">
            <div class="status-card d-flex align-items-center p-4">
                <div class="icon-box bg-primary-subtle me-3">
                    <i class="fs-5 fas fa-book-open text-primary"></i>
                </div>
                <div>
                    <small class="text-uppercase text-secondary fw-semibold">
                        Active Loans
                    </small>
                    @if ($activeCount == 0)
                        <h4 class="mb-0 fw-bold">-</h4>
                    @else
                        <h4 class="mb-0 fw-bold">{{ $activeCount }}</h4>
                    @endif
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-lg-4">
            <div class="status-card d-flex align-items-center p-4">
                <div class="icon-box bg-danger-subtle me-3">
                    <i class="fs-5 fas fa-exclamation-triangle text-danger"></i>
                </div>
                <div>
                    <small class="text-uppercase text-secondary fw-semibold">
                        Overdue
                    </small>
                    @if ($overdueCount == 0)
                        <h4 class="mb-0 fw-bold">-</h4>
                    @else
                        <h4 class="mb-0 fw-bold">{{ $overdueCount }}</h4>
                    @endif
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-lg-4">
            <div class="status-card d-flex align-items-center p-4">
                <div class="icon-box bg-success-subtle me-3">
                    <i class="fs-5 fas fa-check-circle text-success"></i>
                </div>
                <div>
                    <small class="text-uppercase text-secondary fw-semibold">
                        Returned
                    </small>
                    @if ($returnedCount == 0)
                        <h4 class="mb-0 fw-bold">-</h4>
                    @else
                        <h4 class="mb-0 fw-bold">{{ $returnedCount }}</h4>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <div class="loan-history-card mt-4">
        <div class="table-responsive">
            <table class="table loan-table mb-0">
                <thead>
                    <tr>
                        <th class="text-secondary fw-semibold">Book Details</th>
                        <th class="text-secondary fw-semibold">Genre</th>
                        <th class="text-secondary fw-semibold">Loan Date</th>
                        <th class="text-secondary fw-semibold">Due Date</th>
                        <th class="text-secondary fw-semibold">Status</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($loans as $loan)
                        @php
                            $dueDate = \Carbon\Carbon::parse($loan->due_date);

                            $isLate =
                                $loan->status === 'late' ||
                                ($loan->status === 'borrowed' && $dueDate->isBefore(today()));

                            $lateDays = $isLate ? $dueDate->diffInDays(today()) : 0;
                        @endphp

                        <tr>
                            <td>
                                <div class="d-flex align-items-center gap-3">
                                    @if ($loan->book->cover_image)
                                        @php
                                            $coverImage = filter_var($loan->book->cover_image, FILTER_VALIDATE_URL)
                                                ? $loan->book->cover_image
                                                : asset('books/' . $loan->book->cover_image);
                                        @endphp
                                        <img src="{{ $coverImage }}" alt="{{ $loan->book->title }}" class="book-cover">
                                    @else
                                        <div class="cover-placeholder">
                                            <i class="fa-solid fa-book-open"></i>
                                        </div>
                                    @endif

                                    <div>
                                        <h5 class="fw-bold m-0" style="color: #03346E;">{{ $loan->book->title }}</h5>
                                        <p class="text-secondary m-0">{{ $loan->book->author }}</p>
                                    </div>
                                </div>
                            </td>

                            <td>
                                <span
                                    class="badge rounded-pill text-secondary border border-secondary 
                                    px-3 py-2">{{ $loan->book->category->name }}
                                </span>
                            <td>
                                {{ \Carbon\Carbon::parse($loan->loan_date)->translatedFormat('l, j F Y') }}
                            </td>

                            <td>
                                @if ($isLate)
                                    <div class="text-danger fw-semibold">
                                        {{ \Carbon\Carbon::parse($loan->due_date)->translatedFormat('l, j F Y') }}
                                    </div>

                                    <small class="text-danger">
                                        <i class="fas fa-exclamation-circle"></i>
                                        Overdue
                                    </small>
                                @else
                                    <div class="text-primary fw-semibold">
                                        {{ \Carbon\Carbon::parse($loan->due_date)->translatedFormat('l, j F Y') }}
                                    </div>
                                @endif
                            </td>

                            <td>
                                @if ($loan->status == 'borrowed')
                                    <span class="badge rounded-pill text-primary border border-primary px-3 py-2">
                                        Borrowed
                                    </span>
                                @elseif($loan->status == 'returned')
                                    <span class="badge rounded-pill text-success border border-success px-3 py-2">
                                        Returned
                                    </span>
                                @elseif($loan->status == 'late')
                                    <span class="badge rounded-pill text-danger border border-danger px-3 py-2">
                                        Late ({{ $lateDays }} days)
                                    </span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="12" class="text-center text-muted py-5">
                                No loan history found.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="pagination-wrapper">
            <div class="text-secondary">
                Showing {{ $loans->firstItem() ?? 0 }}
                to {{ $loans->lastItem() ?? 0 }}
                of {{ $loans->total() }} results
            </div>

            <div class="d-flex align-items-center gap-2">
                {{-- Previous --}}
                @if ($loans->onFirstPage())
                    <span class="pagination-btn disabled">&laquo;</span>
                @else
                    <a href="{{ $loans->previousPageUrl() }}" class="pagination-btn">
                        &laquo;
                    </a>
                @endif

                {{-- Page Numbers --}}
                @foreach ($loans->getUrlRange(1, $loans->lastPage()) as $page => $url)
                    @if ($page == $loans->currentPage())
                        <span class="pagination-btn active">{{ $page }}</span>
                    @else
                        <a href="{{ $url }}" class="pagination-btn">
                            {{ $page }}
                        </a>
                    @endif
                @endforeach

                {{-- Next --}}
                @if ($loans->hasMorePages())
                    <a href="{{ $loans->nextPageUrl() }}" class="pagination-btn">
                        &raquo;
                    </a>
                @else
                    <span class="pagination-btn disabled">&raquo;</span>
                @endif
            </div>
        </div>
    </div>

    <style>
        .status-card {
            background: #fff;
            border-radius: 16px;
            overflow: hidden;
            border: 1px solid #eef0f2;
            box-shadow: 0 1px 3px rgba(0, 0, 0, .04);
            height: 100%;
        }

        .icon-box {
            width: 50px;
            height: 50px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2rem;
        }

        .status-card small {
            letter-spacing: 1px;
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
