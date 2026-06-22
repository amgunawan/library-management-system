<?php

namespace App\Http\Controllers;

use App\Models\Book;
use Illuminate\Support\Facades\Auth;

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

        return view('user.book-detail', [
            'book' => $book,
            'favoriteBookIds' => $favoriteBookIds,
        ]);
    }
}
