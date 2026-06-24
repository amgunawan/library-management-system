@extends('base.base')

@section('content')
    {{-- Tabs --}}
    <ul class="nav catalog-tabs mb-4">
        <li class="nav-item">
            <a class="nav-link" href="{{ route('admin.dashboard') }}"><i
                    class="fa-regular fa-chart-line me-2"></i>Dashboard</a>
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
@endsection
