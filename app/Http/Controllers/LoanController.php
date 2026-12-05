<?php

namespace App\Http\Controllers;

use App\Models\Loan;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class LoanController extends Controller
{
    public function index()
    {
        $userId = Auth::id();

        $activeCount = DB::table('loans')
            ->where('user_id', $userId)
            ->whereIn('status', ['borrowed', 'late'])
            ->count();

        $overdueCount = DB::table('loans')
            ->where('user_id', $userId)
            ->where('status', 'late')
            ->count();

        $returnedCount = DB::table('loans')
            ->where('user_id', $userId)
            ->where('status', 'returned')
            ->count();

        $loans = Loan::with('book')
            ->where('user_id', $userId)
            ->latest('id')
            ->paginate(5);

        return view('user.loan-history', compact(
            'activeCount',
            'overdueCount',
            'returnedCount',
            'loans'
        ));
    }
}
