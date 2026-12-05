<?php

namespace App\Http\Controllers;

use App\Models\Loan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdminLoanController extends Controller
{
    public function index(Request $request)
    {
        $transactions = DB::table('loans')
            ->join('users', 'loans.user_id', '=', 'users.id')
            ->join('books', 'loans.book_id', '=', 'books.id')
            ->select(
                'loans.id',
                'users.name',
                'books.title',
                'books.author',
                'loans.loan_date',
                'loans.due_date',
                'loans.returned_date',
                'loans.status'
            );

        // Search
        if ($request->filled('search')) {
            $transactions->where(function ($q) use ($request) {
                $q->where('loans.id', 'like', '%' . $request->search . '%')
                    ->orWhere('users.name', 'like', '%' . $request->search . '%');
            });
        }

        // Status
        if ($request->filled('status')) {
            $transactions->where('loans.status', $request->status);
        }

        $transactions = $transactions
            ->latest('loans.id')
            ->paginate(10)
            ->withQueryString();

        return view('admin.loan-transactions', compact('transactions'));
    }

    public function confirmReturn(Loan $loan)
    {
        DB::table('loans')
            ->where('id', $loan->id)
            ->update([
                'status' => 'returned',
                'returned_date' => today(),
                'updated_at' => now(),
            ]);

        return redirect()
            ->route('admin.loan-transactions')
            ->with('success', 'Book returned successfully.');
    }
}
