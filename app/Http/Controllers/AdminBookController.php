<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Category;

class AdminBookController extends Controller
{
    public function index()
    {
        $categories = Category::orderBy('name', 'asc')->get();

        $books = Book::with('category')
            ->orderBy('title')
            ->get();

        return view('admin.book-management', compact('books', 'categories'));
    }
}
