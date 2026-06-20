<?php

namespace App\Http\Controllers;

use App\Models\Wishlist;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

class WishlistController extends Controller
{
    //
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
