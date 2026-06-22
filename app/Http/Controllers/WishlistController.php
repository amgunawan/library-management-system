<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Wishlist;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class WishlistController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        $categories = Category::orderBy('name', 'asc')->get();
        $books = $user->favoriteBooks()
            ->with('category')
            ->orderBy('title', 'asc')
            ->get();

        $favoriteBookIds = [];

        if ($user) {
            $favoriteBookIds = $user->favoriteBooks()
                ->pluck('books.id')
                ->toArray();
        }

        return view('user.wishlist', [
            'user' => $user,
            'categories' => $categories,
            'books' => $books,
            'favoriteBookIds' => $favoriteBookIds,
        ]);
    }

    public function toggle(Request $request)
    {
        $user = Auth::user();

        $wishlist = Wishlist::query()
            ->where('user_id', '=', $user->id)
            ->where('book_id', '=', $request->book_id)
            ->first();

        if ($wishlist) {
            Wishlist::query()
                ->where('user_id', '=', $user->id)
                ->where('book_id', '=', $request->book_id)
                ->delete();
        } else {
            Wishlist::create([
                'user_id' => $user->id,
                'book_id' => $request->book_id,
            ]);
        }

        return back();
    }
}
