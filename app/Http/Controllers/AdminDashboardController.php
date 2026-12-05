<?php

namespace App\Http\Controllers;

use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class AdminDashboardController extends Controller
{
    public function index()
    {
        $totalCollections = DB::table('books')->count();

        $totalCopies = DB::table('books')
            ->sum('total_stock');

        $currentlyBorrowed = DB::table('loans')
            ->whereIn('status', ['borrowed', 'late'])
            ->count();

        $overdue = DB::table('loans')
            ->where('status', 'late')
            ->count();

        $monthlyBorrowingTrends = DB::table('loans')
            ->selectRaw('MONTH(loan_date) as month, COUNT(*) as total')
            ->whereYear('loan_date', now()->year)
            ->groupByRaw('MONTH(loan_date)')
            ->orderBy('month')
            ->get();

        $monthlyLabels = collect(range(1, 12))->map(function ($month) {
            return Carbon::create()->month($month)->format('M');
        });

        $monthlyData = collect(range(1, 12))->map(function ($month) use ($monthlyBorrowingTrends) {
            $record = $monthlyBorrowingTrends->firstWhere('month', $month);
            return $record ? $record->total : 0;
        });

        $bookAvailability = [
            'available' => DB::table('books')
                ->where('available_stock', '>', 1)
                ->count(),

            'limited' => DB::table('books')
                ->where('available_stock', 1)
                ->count(),

            'outOfStock' => DB::table('books')
                ->where('available_stock', 0)
                ->count(),
        ];

        $borrowedGenres = DB::table('loans')
            ->join('books', 'loans.book_id', '=', 'books.id')
            ->join('categories', 'books.category_id', '=', 'categories.id')
            ->whereIn('loans.status', ['borrowed', 'late', 'returned'])
            ->select(
                'categories.name',
                DB::raw('COUNT(loans.id) as total')
            )
            ->groupBy('categories.id', 'categories.name')
            ->orderByDesc('total')
            ->limit(5)
            ->get();

        $borrowedBooks = DB::table('loans')
            ->join('books', 'loans.book_id', '=', 'books.id')
            ->whereIn('loans.status', ['borrowed', 'late', 'returned'])
            ->select(
                'books.title',
                DB::raw('COUNT(loans.id) as total')
            )
            ->groupBy('books.id', 'books.title')
            ->orderByDesc('total')
            ->limit(5)
            ->get();

        $recentTransactions = DB::table('loans')
            ->join('users', 'loans.user_id', '=', 'users.id')
            ->join('books', 'loans.book_id', '=', 'books.id')
            ->select(
                'loans.id',
                'users.name',
                'books.title',
                'books.author',
                'loans.loan_date',
                'loans.due_date',
                'loans.status'
            )
            ->latest('loans.updated_at')
            ->limit(5)
            ->get();

        return view('admin.dashboard', compact(
            'totalCollections',
            'totalCopies',
            'currentlyBorrowed',
            'overdue',
            'monthlyLabels',
            'monthlyData',
            'bookAvailability',
            'borrowedGenres',
            'borrowedBooks',
            'recentTransactions'
        ));
    }
}
