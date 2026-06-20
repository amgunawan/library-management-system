<?php

namespace Database\Seeders;

use App\Models\Book;
use App\Models\User;
use App\Models\Wishlist;
use Illuminate\Database\Seeder;

class WishlistSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $users = User::all();
        $books = Book::all();

        if ($users->isEmpty() || $books->isEmpty()) {
            return;
        }

        foreach ($users as $user) {
            // ambil 2–3 buku random sebagai favorite
            $randomBooks = $books->random(min(3, $books->count()));

            foreach ($randomBooks as $book) {
                Wishlist::firstOrCreate([
                    'user_id' => $user->id,
                    'book_id' => $book->id,
                ]);
            }
        }
    }
}
