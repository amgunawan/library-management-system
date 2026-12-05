@extends('base.base')

@section('content')
    {{-- Tabs --}}
    <ul class="nav catalog-tabs mb-4">
        <li class="nav-item">
            <a class="nav-link" href="{{ route('admin.dashboard') }}"><i class="fas fa-chart-line me-2"></i>Dashboard</a>
        </li>
        <li class="nav-item">
            <a class="nav-link" href="{{ route('admin.book-management') }}"><i class="fas fa-book-open-reader me-2"></i>Book
                Management</a>
        </li>
        <li class="nav-item">
            <a class="nav-link active" href="{{ route('admin.loan-transactions') }}"><i
                    class="fas fa-arrow-right-arrow-left me-2"></i>Loan
                Transactions</a>
        </li>
    </ul>

    <form method="GET" action="{{ route('admin.loan-transactions') }}">
        <div class="row g-3 align-items-center mb-4">
            {{-- Search --}}
            <div class="col-12 col-lg-6">
                <div class="search-box h-100">
                    <i class="fa-solid fa-magnifying-glass search-icon"></i>

                    <input type="text" name="search" value="{{ request('search') }}" class="form-control search-input"
                        placeholder="Search transactions by ID or borrower…" autocomplete="off"
                        onkeydown="if(event.key === 'Enter') this.form.submit()">
                </div>
            </div>

            {{-- Status --}}
            <div class="col-12 col-lg-2 offset-lg-3">
                <select name="status" class="status-input form-select filter-control" onchange="this.form.submit()">
                    <option value="">All Status</option>
                    <option value="borrowed" {{ request('status') == 'borrowed' ? 'selected' : '' }}>Borrowed</option>
                    <option value="returned" {{ request('status') == 'returned' ? 'selected' : '' }}>Returned</option>
                    <option value="late" {{ request('status') == 'late' ? 'selected' : '' }}>Late</option>
                </select>
            </div>

            <div class="col-12 col-lg-1">
                <a href="{{ route('admin.loan-transactions') }}"
                    class="btn button-light filter-control d-flex align-items-center justify-content-center">
                    Reset
                </a>
            </div>
        </div>
    </form>

    <div class="loan-card">
        <div class="table-responsive">
            <table class="table loan-table mb-0">
                <thead>
                    <tr>
                        <th class="text-secondary fw-semibold">Loan ID</th>
                        <th class="text-secondary fw-semibold">Borrower</th>
                        <th class="text-secondary fw-semibold">Book Details</th>
                        <th class="text-secondary fw-semibold">Loan Date</th>
                        <th class="text-secondary fw-semibold">Due Date</th>
                        <th class="text-secondary fw-semibold">Returned Date</th>
                        <th class="text-secondary fw-semibold">Status</th>
                        <th class="text-secondary fw-semibold">Action</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach ($transactions as $transaction)
                        @php
                            $dueDate = \Carbon\Carbon::parse($transaction->due_date);

                            $isLate =
                                $transaction->status === 'late' ||
                                ($transaction->status === 'borrowed' && $dueDate->isBefore(today()));

                            $lateDays = $isLate ? $dueDate->diffInDays(today()) : 0;
                        @endphp

                        <tr>
                            <td class="fw-semibold" style="font-family: 'Inconsolata', monospace;">
                                #{{ $transaction->id }}</td>
                            <td>{{ $transaction->name }}</td>
                            <td>
                                <div>
                                    <h5 class="fw-bold m-0" style="color: #03346E;">{{ $transaction->title }}
                                    </h5>
                                    <p class="text-secondary m-0">{{ $transaction->author }}</p>
                                </div>
                            </td>
                            <td>{{ \Carbon\Carbon::parse($transaction->loan_date)->format('d M Y') }}</td>
                            <td>{{ \Carbon\Carbon::parse($transaction->due_date)->format('d M Y') }}</td>
                            <td>
                                @if ($transaction->returned_date)
                                    {{ \Carbon\Carbon::parse($transaction->returned_date)->format('d M Y') }}
                                @else
                                    -
                                @endif
                            </td>
                            <td>
                                @if ($transaction->status == 'borrowed')
                                    <span
                                        class="badge rounded-pill text-primary border border-primary bg-primary-subtle px-3 py-2">
                                        Borrowed
                                    </span>
                                @elseif($transaction->status == 'returned')
                                    <span
                                        class="badge rounded-pill text-success border border-success bg-success-subtle px-3 py-2">
                                        Returned
                                    </span>
                                @elseif($transaction->status == 'late')
                                    <span
                                        class="badge rounded-pill text-danger border border-danger bg-danger-subtle px-3 py-2">
                                        Late ({{ $lateDays }} days)
                                    </span>
                                @endif
                            </td>
                            <td>
                                @if ($transaction->status == 'returned')
                                    -
                                @else
                                    <form action="{{ route('admin.loan-confirm-return', $transaction->id) }}"
                                        method="POST" class="d-inline">
                                        @csrf

                                        <button type="submit" class="btn btn-sm btn-success">
                                            <i class="fas fa-check"></i>
                                        </button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="pagination-wrapper">
            <div class="text-secondary">
                Showing {{ $transactions->firstItem() ?? 0 }}
                to {{ $transactions->lastItem() ?? 0 }}
                of {{ $transactions->total() }} results
            </div>

            <div class="d-flex align-items-center gap-2">
                {{-- Previous --}}
                @if ($transactions->onFirstPage())
                    <span class="pagination-btn disabled">&laquo;</span>
                @else
                    <a href="{{ $transactions->previousPageUrl() }}" class="pagination-btn">
                        &laquo;
                    </a>
                @endif

                {{-- Page Numbers --}}
                @foreach ($transactions->getUrlRange(1, $transactions->lastPage()) as $page => $url)
                    @if ($page == $transactions->currentPage())
                        <span class="pagination-btn active">{{ $page }}</span>
                    @else
                        <a href="{{ $url }}" class="pagination-btn">
                            {{ $page }}
                        </a>
                    @endif
                @endforeach

                {{-- Next --}}
                @if ($transactions->hasMorePages())
                    <a href="{{ $transactions->nextPageUrl() }}" class="pagination-btn">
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

        .loan-card {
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
