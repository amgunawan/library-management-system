<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Book;
use App\Models\Category;

class BookSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categoryIds = Category::pluck('id', 'slug');

        $books = [

            [
                'title' => 'Filosofi Teras',
                'author' => 'Henry Manampiring',
                'category' => 'philosophy',
                'isbn' => '9786024125189',
                'publisher' => 'Kompas',
                'published_year' => 2018,
                'description' => 'A practical introduction to Stoic philosophy for dealing with modern life problems.',
                'cover_image' => 'https://m.media-amazon.com/images/S/compressed.photo.goodreads.com/books/1548033656i/42861019.jpg',
                'total_stock' => 5,
                'available_stock' => 3,
            ],

            [
                'title' => 'Meditations',
                'author' => 'Marcus Aurelius',
                'category' => 'philosophy',
                'isbn' => '9780812968255',
                'publisher' => 'Penguin Classics',
                'published_year' => 180,
                'description' => 'A Roman emperor’s personal reflections on Stoic philosophy and self-improvement.',
                'cover_image' => 'https://m.media-amazon.com/images/I/71wSz6VVk6L._SL1500_.jpg',
                'total_stock' => 4,
                'available_stock' => 4,
            ],

            [
                'title' => 'Laskar Pelangi',
                'author' => 'Andrea Hirata',
                'category' => 'fiction',
                'isbn' => '9793062797',
                'publisher' => 'Bentang Pustaka',
                'published_year' => 2005,
                'description' => 'The story of ten children from Belitung striving for education.',
                'cover_image' => 'https://m.media-amazon.com/images/S/compressed.photo.goodreads.com/books/1489732961i/1362193.jpg',
                'total_stock' => 6,
                'available_stock' => 2,
            ],

            [
                'title' => "Bumi Manusia",
                'author' => 'Pramoedya Ananta Toer',
                'category' => 'fiction',
                'isbn' => '9798659120',
                'publisher' => 'Hasta Mitra',
                'published_year' => 1980,
                'description' => 'A historical novel about the indigenous struggle during the Dutch colonial era.',
                'cover_image' => 'https://cdn.gramedia.com/uploads/product-metas/zmr2-dac-e.jpg',
                'total_stock' => 5,
                'available_stock' => 5,
            ],

            [
                'title' => 'Economics 101',
                'author' => 'Alfred L. Malabre Jr.',
                'category' => 'economics',
                'isbn' => '9786230072949',
                'publisher' => 'Andrews McMeel',
                'published_year' => 1996,
                'description' => 'An introduction to basic economic concepts for general readers.',
                'cover_image' => 'https://cdn.gramedia.com/uploads/product-metas/i-ppi-g-i-.jpg',
                'total_stock' => 4,
                'available_stock' => 4,
            ],

            [
                'title' => 'Sejarah Indonesia Modern 1200-2008',
                'author' => 'M.C. Ricklefs',
                'category' => 'history',
                'isbn' => '9789790241152',
                'publisher' => 'Serambi',
                'published_year' => 2008,
                'description' => 'A comprehensive study of Indonesian history from ancient times to the reform era.',
                'cover_image' => 'https://www.lib.bwi.go.id/wp-content/uploads/2021/01/335-scaled.jpg',
                'total_stock' => 3,
                'available_stock' => 1,
            ],

            [
                'title' => 'Atomic Habits',
                'author' => 'James Clear',
                'category' => 'self-development',
                'isbn' => '9786020633176',
                'publisher' => 'Gramedia Pustaka Utama',
                'published_year' => 2018,
                'description' => 'Strategies for building small habits that lead to remarkable results.',
                'cover_image' => 'https://cdn.gramedia.com/uploads/items/9786020633176_.Atomic_Habit.jpg',
                'total_stock' => 7,
                'available_stock' => 6,
            ],

            [
                'title' => 'Sejarah Singkat Waktu',
                'author' => 'Stephen Hawking',
                'category' => 'science',
                'isbn' => '9789792292121',
                'publisher' => 'Bantam Books',
                'published_year' => 1988,
                'description' => 'A popular explanation of cosmology, space, and time.',
                'cover_image' => 'https://cdn.gramedia.com/uploads/items/9789792292121_a-brief-history-of-time_sejarah-singkat-waktu.jpg',
                'total_stock' => 3,
                'available_stock' => 3,
            ],

        ];

        foreach ($books as $book) {
            $categoryId = $categoryIds[$book['category']] ?? null;

            if (! $categoryId) {
                continue;
            }

            unset($book['category']);
            $book['category_id'] = $categoryId;

            Book::updateOrCreate(
                ['title' => $book['title'], 'author' => $book['author']],
                $book
            );
        }
    }
}
