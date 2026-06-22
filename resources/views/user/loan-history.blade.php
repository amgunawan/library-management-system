@extends('base.base')

@section('content')
    {{-- Tabs --}}
    <ul class="nav catalog-tabs mb-4">
        <li class="nav-item">
            <a class="nav-link" href="{{ route('home') }}">Collection Catalog</a>
        </li>
        @auth
            <li class="nav-item">
                <a class="nav-link active" href="{{ route('loan-history') }}">Loan History</a>
            </li>
        @endauth
    </ul>
@endsection
