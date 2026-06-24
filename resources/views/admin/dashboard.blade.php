@extends('base.base')

@section('content')
    {{-- Tabs --}}
    <ul class="nav catalog-tabs mb-4">
        <li class="nav-item">
            <a class="nav-link active" href="{{ route('admin.dashboard') }}"><i
                    class="fa-regular fa-chart-line me-2"></i>Dashboard</a>
        </li>
        <li class="nav-item">
            <a class="nav-link" href="{{ route('admin.book-management') }}"><i class="fas fa-book-open-reader me-2"></i>Book
                Management</a>
        </li>
        <li class="nav-item">
            <a class="nav-link" href="{{ route('admin.loan-transactions') }}"><i
                    class="fas fa-arrow-right-arrow-left me-2"></i>Loan Transactions</a>
        </li>
    </ul>

    <div class="row g-3 mb-4">
        <div class="col-12 col-sm-6 col-lg-3">
            <div class="status-card d-flex align-items-center p-4">
                <div class="icon-box bg-primary-subtle me-3">
                    <i class="fs-5 fas fa-book-open text-primary"></i>
                </div>
                <div>
                    <small class="text-uppercase text-secondary fw-semibold">
                        Total Collections
                    </small>
                    <h4 class="mb-0 fw-bold">{{ $totalCollections }}</h4>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-lg-3">
            <div class="status-card d-flex align-items-center p-4">
                <div class="icon-box bg-success-subtle me-3">
                    <i class="fs-5 fas fa-layer-group text-success"></i>
                </div>
                <div>
                    <small class="text-uppercase text-secondary fw-semibold">
                        Total Copies
                    </small>
                    <h4 class="mb-0 fw-bold">{{ $totalCopies }}</h4>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-lg-3">
            <div class="status-card d-flex align-items-center p-4">
                <div class="icon-box bg-warning-subtle me-3">
                    <i class="fs-5 fas fa-book-bookmark text-warning"></i>
                </div>
                <div>
                    <small class="text-uppercase text-secondary fw-semibold">
                        Currently Borrowed
                    </small>
                    <h4 class="mb-0 fw-bold">{{ $currentlyBorrowed }}</h4>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-lg-3">
            <div class="status-card d-flex align-items-center p-4">
                <div class="icon-box bg-danger-subtle me-3">
                    <i class="fas fa-exclamation-triangle text-danger"></i>
                </div>
                <div>
                    <small class="text-uppercase text-secondary fw-semibold">
                        Overdue
                    </small>
                    <h4 class="mb-0 fw-bold">{{ $overdue }}</h4>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-12 col-sm-6 col-lg-8">
            <div class="status-card p-4">
                <div class="mb-3">
                    <i class="fas fa-line-chart text-secondary me-2"></i>
                    <small class="text-uppercase text-secondary fw-semibold">
                        Monthly Borrowing Trends
                    </small>
                </div>

                <canvas id="monthlyTrendChart"></canvas>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-lg-4">
            <div class="status-card p-4">
                <div class="mb-3">
                    <i class="fas fa-pie-chart text-secondary me-2"></i>
                    <small class="text-uppercase text-secondary fw-semibold">
                        Book Availability
                    </small>
                </div>

                <canvas id="availabilityChart"></canvas>
            </div>
        </div>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-12 col-sm-6 col-lg-6">
            <div class="status-card p-4">
                <div class="mb-3">
                    <i class="fas fa-chart-column text-secondary me-2"></i>
                    <small class="text-uppercase text-secondary fw-semibold">
                        Most Borrowed Book Genres
                    </small>
                </div>

                <canvas id="genreChart"></canvas>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-lg-6">
            <div class="status-card p-4">
                <div class="mb-3">
                    <i class="fas fa-chart-column text-secondary me-2"></i>
                    <small class="text-uppercase text-secondary fw-semibold">
                        Most Borrowed Books
                    </small>
                </div>

                <canvas id="bookChart"></canvas>
            </div>
        </div>
    </div>

    <div class="col-12">
        <div class="status-card p-4">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <div>
                    <i class="fas fa-clock-rotate-left text-secondary me-2"></i>
                    <small class="text-uppercase text-secondary fw-semibold">
                        Latest Loan Activity
                    </small>
                </div>

                <a href="{{ route('admin.loan-transactions') }}" class="pill-btn px-3 py-2">
                    See All
                    <i class="fa-solid fa-arrow-right ms-2"></i>
                </a>
            </div>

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
                                <th class="text-secondary fw-semibold">Status</th>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach ($recentTransactions as $transaction)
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
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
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

        #monthlyTrendChart,
        #availabilityChart,
        #genreChart,
        #bookChart {
            position: relative;
            height: 360px !important;
        }

        .pill-btn {
            display: inline-block;
            border: none;
            background: #e9ecef;
            color: #374151;
            font-weight: 600;
            border-radius: 999px;
            border: 2px solid #374151;
            font-size: 0.95rem;
            transition: background .15s ease, color .15s ease;
            text-decoration: none;
        }

        .pill-btn:hover {
            background: #dde1e6;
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
    </style>

    <script>
        const monthlyLabels = @json($monthlyLabels);
        const monthlyData = @json($monthlyData);

        new Chart(document.getElementById('monthlyTrendChart'), {
            type: 'line',
            data: {
                labels: monthlyLabels,
                datasets: [{
                    label: 'Borrowings',
                    data: monthlyData,
                    borderColor: '#03346E',
                    backgroundColor: 'rgba(3, 52, 110, 0.1)',
                    fill: true,
                    tension: 0.4,
                    pointRadius: 4,
                    pointHoverRadius: 6,
                    pointBackgroundColor: '#03346E',
                    pointBorderColor: '#03346E'
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                interaction: {
                    intersect: false,
                    mode: 'index'
                },
                plugins: {
                    legend: {
                        display: false
                    }
                },
                scales: {
                    x: {
                        grid: {
                            display: false
                        }
                    },
                    y: {
                        beginAtZero: true,
                        ticks: {
                            precision: 0
                        }
                    }
                }
            }
        });

        const availabilityChart = document.getElementById('availabilityChart');

        new Chart(availabilityChart, {
            type: 'doughnut',
            data: {
                labels: [
                    'Available',
                    'Limited',
                    'Out of Stock'
                ],
                datasets: [{
                    data: [
                        {{ $bookAvailability['available'] }},
                        {{ $bookAvailability['limited'] }},
                        {{ $bookAvailability['outOfStock'] }}
                    ],
                    backgroundColor: [
                        '#03346E',
                        '#03346E99',
                        '#03346E4D'
                    ],
                    borderColor: '#FFFFFF',
                    borderWidth: 4
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                cutout: '55%',
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: {
                            usePointStyle: true,
                            pointStyle: 'circle',
                            padding: 20
                        }
                    }
                }
            }
        });

        const genreLabels = @json($borrowedGenres->pluck('name'));
        const genreTotals = @json($borrowedGenres->pluck('total'));

        new Chart(document.getElementById('genreChart'), {
            type: 'bar',
            data: {
                labels: genreLabels,
                datasets: [{
                    data: genreTotals,
                    backgroundColor: '#03346E',
                    borderRadius: 12,
                    borderSkipped: false,
                    barPercentage: 0.8
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: false
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            precision: 0
                        }
                    }
                }
            }
        });

        const fullBookLabels = @json($borrowedBooks->pluck('title'));
        const bookLabels = fullBookLabels.map(title =>
            title.length > 15 ?
            title.substring(0, 15) + '...' :
            title
        );
        const bookTotals = @json($borrowedBooks->pluck('total'));

        new Chart(document.getElementById('bookChart'), {
            type: 'bar',
            data: {
                labels: bookLabels,
                datasets: [{
                    data: bookTotals,
                    backgroundColor: '#03346E',
                    borderRadius: 12,
                    borderSkipped: false,
                    barPercentage: 0.8
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: false
                    },
                    tooltip: {
                        callbacks: {
                            title: function(context) {
                                return fullBookLabels[context[0].dataIndex];
                            }
                        }
                    }
                },
                scales: {
                    x: {
                        ticks: {
                            maxRotation: 0,
                            minRotation: 0
                        }
                    },
                    y: {
                        beginAtZero: true,
                        ticks: {
                            precision: 0
                        }
                    }
                }
            }
        });
    </script>
@endsection
