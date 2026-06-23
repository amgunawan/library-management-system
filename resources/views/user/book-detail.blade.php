@extends('base.base')

@section('content')
    {{-- Back Button --}}
    <a href="{{ route('home') }}" class="pill-btn">
        <i class="fa-solid fa-arrow-left me-2"></i>
        Back to Catalog
    </a>

    <div class="book-card mt-4 p-2">
        <div class="text-center p-4">
            <div class="book-cover mb-4">
                @if ($book->cover_url)
                    <img src="{{ $book->cover_url }}" alt="Book cover {{ $book->title }}" class="cover-image" loading="lazy">
                @else
                    <div class="cover-placeholder">
                        <i class="fa-solid fa-book-open"></i>
                    </div>
                @endif
            </div>

            <hr class="my-4">

            {{-- Availability --}}
            <div class="d-flex justify-content-between mb-2">
                <p class="mb-0">Book Availability</p>

                @if ($book->available_stock == 1)
                    <span class="text-warning fw-bold">
                        Limited
                    </span>
                @elseif ($book->available_stock > 0)
                    <span class="text-success fw-bold">
                        Available
                    </span>
                @else
                    <span class="text-danger fw-bold">
                        Out of Stock
                    </span>
                @endif
            </div>

            @php
                $percentage = $book->total_stock > 0 ? ($book->available_stock / $book->total_stock) * 100 : 0;
            @endphp

            <div class="progress" style="height: 14px;">
                <div class="progress-bar {{ $book->available_stock > 1 ? 'bg-success' : 'bg-warning' }}"
                    style="width: {{ $percentage }}%">
                </div>
            </div>

            <div class="d-flex justify-content-between mt-2 mb-0">
                <span>
                    Remaining Stock:
                    <strong>{{ $book->available_stock }}</strong>
                </span>

                <span>
                    Total Collection:
                    <strong>{{ $book->total_stock }}</strong>
                </span>
            </div>
        </div>
    </div>

    <div class="book-card mt-4 p-2">
        <div class="p-4">
            <h3 class="fw-bold mb-1">{{ $book->title }}</h3>
            <h5 style="color: #9ca3af;">{{ $book->author }}</h5>

            <hr>

            <p class="text-uppercase text-secondary fw-semibold mb-2">Book Summary</p>
            <div class="mb-4">
                {{ !empty($book->description) ? $book->description : 'No Summary.' }}</div>

            <p class="text-uppercase text-secondary fw-semibold mb-2">Detailed Specifications</p>

            <div class="row g-3">
                <div class="col-md-6">
                    <div class="bg-light rounded-4 p-3">
                        <div class="text-secondary">ISBN</div>
                        <div class="fw-bold fs-5">
                            @if (!empty($book->isbn))
                                <div style="font-family: 'Inconsolata', monospace;">{{ $book->isbn }}</div>
                            @else
                                N/A
                            @endif
                        </div>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="bg-light rounded-4 p-3">
                        <div class="text-secondary">Publisher</div>
                        <div class="fw-bold fs-5">{{ !empty($book->publisher) ? $book->publisher : 'N/A' }}</div>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="bg-light rounded-4 p-3">
                        <div class="text-secondary">Publication Year</div>
                        <div class="fw-bold fs-5">
                            {{ !empty($book->published_year) ? $book->published_year : 'N/A' }}</div>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="bg-light rounded-4 p-3">
                        <div class="text-secondary">Category</div>
                        <div class="fw-bold fs-5">{{ $book->category->name }}</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @if ($book->available_stock > 0)
        <div class="book-card mt-4 p-2">
            <div class="p-4">
                <h4 class="fw-bold">
                    <i class="fa-regular fa-calendar me-2 text-primary"></i>
                    Self-Service Borrowing Form
                </h4>

                <hr>

                @if ($hasLateLoan)
                    <div class="alert alert-danger p-5 text-center rounded-4 m-0">
                        <div class="mb-3">
                            <i class="fa-solid fa-triangle-exclamation fa-3x text-danger"></i>
                        </div>

                        <h4 class="fw-bold">Form Locked! Borrowing Access Suspended</h4>

                        <p class="mt-3 text-danger custom-padding">
                            The system has detected that you have books that are <strong>past their return
                                deadline</strong>. In accordance with library regulations, you are not allowed to borrow
                            new books until all overdue items are returned.
                        </p>

                        <a href="{{ route('loan-history') }}" class="btn btn-danger mt-3 px-4 py-2 rounded-pill">
                            Loan History
                            <i class="fa-solid fa-arrow-right ms-2"></i>
                        </a>
                    </div>
                @else
                    <form action="{{ route('loan-book', $book->id) }}" method="POST">
                        @csrf
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Borrowing Start Date</label>
                                <input type="date" class="form-control" id="borrow_date" name="borrow_date"
                                    min="{{ now()->format('Y-m-d') }}" value="{{ now()->format('Y-m-d') }}">
                                <small id="borrow_date_error" class="text-danger d-none">
                                    Borrow date cannot be earlier than today.
                                </small>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-bold">Return Deadline</label>
                                <div class="border rounded-3 p-2 bg-light" style="color: #03346E;">
                                    <i class="fa-regular fa-clock me-2 text-primary"></i>
                                    <strong id="return_deadline"></strong>
                                </div>

                                <small class="text-secondary fst-italic">* Standard borrowing period is limited to 7
                                    days.</small>
                            </div>
                        </div>

                        <div class="form-check mt-3">
                            <input class="form-check-input" type="checkbox" id="agreeTerms">
                            <label class="form-check-label" for="agreeTerms">
                                By borrowing this book, you agree to take proper care of it and return it on or before the
                                specified due date.
                            </label>
                        </div>

                        <div class="d-flex gap-3 mt-4">
                            <button type="submit" class="btn button-primary px-4" id="createLoanBtn" disabled>
                                Create Loan
                            </button>

                            <a href="{{ route('home') }}" class="btn button-light px-4">Cancel</a>
                        </div>
                    </form>
                @endif
            </div>
        </div>
    @endif

    <style>
        .pill-btn {
            border: none;
            background: #e9ecef;
            color: #374151;
            font-weight: 600;
            padding: 10px 22px;
            border-radius: 999px;
            font-size: 0.95rem;
            transition: background .15s ease, color .15s ease;
            text-decoration: none;
        }

        .pill-btn:hover {
            background: #dde1e6;
        }

        .book-card {
            background: #fff;
            border-radius: 16px;
            overflow: hidden;
            border: 1px solid #eef0f2;
            box-shadow: 0 1px 3px rgba(0, 0, 0, .04);
            height: 100%;
        }

        .book-cover {
            position: relative;
            height: 400px;
            display: flex;
            align-items: center;
            justify-content: center;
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
            width: 300px;
            height: 400px;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(135deg, #03346E 0%, #0f9b8e 100%);
            box-shadow: 0 6px 16px rgba(0, 0, 0, .15);
        }

        .cover-placeholder i {
            font-size: 4rem;
            color: rgba(255, 255, 255, .35);
        }

        #borrow_date {
            height: 42px;
            padding: 0.5rem 0.75rem;
            font-size: 1rem;
        }

        .custom-padding {
            padding-left: 1rem;
            padding-right: 1rem;
        }

        @media (min-width: 768px) {
            .custom-padding {
                padding-left: 2.5rem;
                padding-right: 2.5rem;
            }
        }

        @media (min-width: 1600px) {
            .custom-padding {
                padding-left: 20rem;
                padding-right: 20rem;
            }
        }
    </style>

    <script>
        document.addEventListener('DOMContentLoaded', function() {

            const borrowDateInput = document.getElementById('borrow_date');
            const returnDeadline = document.getElementById('return_deadline');
            const errorText = document.getElementById('borrow_date_error');
            const today = new Date().toISOString().split('T')[0];

            function updateDeadline() {
                const date = new Date(borrowDateInput.value);

                if (isNaN(date.getTime())) return;

                date.setDate(date.getDate() + 7);

                returnDeadline.textContent = date.toLocaleDateString('en-US', {
                    weekday: 'long',
                    day: '2-digit',
                    month: 'long',
                    year: 'numeric'
                });
            }

            updateDeadline();

            borrowDateInput.addEventListener('change', function() {

                if (this.value < today) {
                    this.value = today;

                    errorText.classList.remove('d-none');

                    updateDeadline();
                    return;
                }

                errorText.classList.add('d-none');
                updateDeadline();
            });
        });

        const checkbox = document.getElementById('agreeTerms');
        const button = document.getElementById('createLoanBtn');

        checkbox.addEventListener('change', function() {
            button.disabled = !this.checked;
        });
    </script>
@endsection
