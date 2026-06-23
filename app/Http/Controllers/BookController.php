<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Loan;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class BookController extends Controller
{
    public function index(Book $book)
    {
        $book->load('category');

        $favoriteBookIds = [];

        if (Auth::check()) {
            $favoriteBookIds = Auth::user()
                ->favoriteBooks()
                ->pluck('books.id')
                ->toArray();
        }

        $hasLateLoan = DB::table('loans')
            ->where('user_id', Auth::id())
            ->where('status', 'late')
            ->exists();

        return view('user.book-detail', [
            'book' => $book,
            'favoriteBookIds' => $favoriteBookIds,
            'hasLateLoan' => $hasLateLoan,
        ]);
    }

    public function loan(Request $request, Book $book)
    {
        $request->validate([
            'borrow_date' => 'required|date',
        ]);

        $hasLateLoan = DB::table('loans')
            ->where('user_id', Auth::id())
            ->where('status', 'late')
            ->exists();

        if ($hasLateLoan) {
            return redirect()
                ->back()
                ->with('error', 'You cannot borrow books because you still have overdue loans.');
        }

        DB::transaction(function () use ($request, $book) {
            if ($book->available_stock <= 0) {
                throw new \Exception('Book is out of stock.');
            }

            $borrowDate = Carbon::parse($request->borrow_date);

            Loan::create([
                'user_id'   => Auth::id(),
                'book_id'   => $book->id,
                'loan_date' => $borrowDate,
                'due_date'  => $borrowDate->copy()->addDays(7),
                'status'    => 'borrowed',
            ]);

            $book->decrement('available_stock', 1);
        });

        return redirect()
            ->route('loan-history')
            ->with('success', 'Book loan created successfully.');
    }
}
