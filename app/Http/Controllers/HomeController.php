<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Category;
use Illuminate\Support\Facades\Auth;

class HomeController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        $categories = Category::orderBy('name', 'asc')->get();
        $books = Book::with('category')
            ->orderBy('title', 'asc')
            ->get();

        $favoriteBookIds = [];

        if ($user) {
            $favoriteBookIds = $user->favoriteBooks()
                ->pluck('books.id')
                ->toArray();
        }

        return view('home', [
            'user' => $user,
            'categories' => $categories,
            'books' => $books,
            'favoriteBookIds' => $favoriteBookIds,
        ]);
    }
}
