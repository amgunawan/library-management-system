<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class WishlistController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();

        $categories = Category::has('books')
            ->orderBy('name', 'asc')
            ->get();

        $books = $user->favoriteBooks()->with('category');

        // Search
        if ($request->filled('search')) {
            $books->where(function ($q) use ($request) {
                $q->where('title', 'like', '%' . $request->search . '%')
                    ->orWhere('author', 'like', '%' . $request->search . '%');
            });
        }

        // Category
        if ($request->filled('category')) {
            $books->whereHas('category', function ($q) use ($request) {
                $q->where('slug', $request->category);
            });
        }

        // Status
        if ($request->filled('status')) {
            if ($request->status === 'available') {
                $books->where('available_stock', '>', 1);
            }

            if ($request->status === 'limited') {
                $books->where('available_stock', 1);
            }

            if ($request->status === 'out_of_stock') {
                $books->where('available_stock', 0);
            }
        }

        // Sort
        switch ($request->sort) {
            case 'za':
                $books->orderBy('title', 'desc');
                break;

            case 'newest':
                $books->orderBy('created_at', 'desc');
                break;

            case 'oldest':
                $books->orderBy('created_at', 'asc');
                break;

            case 'az':
            default:
                $books->orderBy('title', 'asc');
                break;
        }

        $books = $books->paginate(20)->withQueryString();

        $favoriteBookIds = $user
            ->favoriteBooks()
            ->pluck('books.id')
            ->toArray();

        return view('user.wishlist', compact(
            'user',
            'categories',
            'books',
            'favoriteBookIds'
        ));
    }

    public function toggle(Request $request)
    {
        $user = Auth::user();
        $bookId = $request->book_id;

        $exists = $user->favoriteBooks()->where('book_id', $bookId)->exists();

        if ($exists) {
            $user->favoriteBooks()->detach($bookId);

            return back()->with('success', 'Removed from favorite');
        } else {
            $user->favoriteBooks()->attach($bookId);

            return back()->with('success', 'Added to favorite');
        }
    }
}
