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
                'total_stock' => 1,
                'available_stock' => 0,
            ],

            [
                'title' => 'Meditations',
                'author' => 'Marcus Aurelius',
                'category' => 'philosophy',
                'isbn' => '9780812968255',
                'publisher' => 'Penguin Classics',
                'published_year' => 2003,
                'description' => 'A Roman emperor’s personal reflections on Stoic philosophy and self-improvement.',
                'cover_image' => 'https://m.media-amazon.com/images/I/71wSz6VVk6L._SL1500_.jpg',
                'total_stock' => 4,
                'available_stock' => 4,
            ],

            [
                'title' => 'Laskar Pelangi',
                'author' => 'Andrea Hirata',
                'category' => 'fiction',
                'isbn' => '9786022916628',
                'publisher' => 'Bentang Pustaka',
                'published_year' => 2005,
                'description' => 'The story of ten children from Belitung striving for education.',
                'cover_image' => 'https://m.media-amazon.com/images/S/compressed.photo.goodreads.com/books/1489732961i/1362193.jpg',
                'total_stock' => 6,
                'available_stock' => 5,
            ],

            [
                'title' => "Bumi Manusia",
                'author' => 'Pramoedya Ananta Toer',
                'category' => 'fiction',
                'isbn' => '9789799731234',
                'publisher' => 'Hasta Mitra',
                'published_year' => 1980,
                'description' => 'A historical novel about the indigenous struggle during the Dutch colonial era.',
                'cover_image' => 'https://cdn.gramedia.com/uploads/product-metas/zmr2-dac-e.jpg',
                'total_stock' => 5,
                'available_stock' => 3,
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
                'available_stock' => 3,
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
                'available_stock' => 2,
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
                'available_stock' => 5,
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
                'total_stock' => 1,
                'available_stock' => 1,
            ],

            [
                'title' => 'Sapiens',
                'author' => 'Yuval Noah Harari',
                'category' => 'science',
                'isbn' => '9780099590088',
                'publisher' => 'Harper',
                'published_year' => 2015,
                'description' => 'A brief history of humankind from the Stone Age to the modern era.',
                'cover_image' => 'https://cdn.gramedia.com/uploads/images/1/28180/image_highres/HCO_SAPI2018MTH06.jpeg',
                'total_stock' => 5,
                'available_stock' => 4,
            ],

            [
                'title' => 'Thinking, Fast and Slow',
                'author' => 'Daniel Kahneman',
                'category' => 'self-development',
                'isbn' => '9786020637181',
                'publisher' => 'Farrar, Straus and Giroux',
                'published_year' => 2011,
                'description' => 'Explores the two systems that drive the way humans think and make decisions.',
                'cover_image' => 'https://cdn.gramedia.com/uploads/items/9786020637181_THINKING_FAST_AND_SLOW_C_1_4-1.jpg',
                'total_stock' => 4,
                'available_stock' => 4,
            ],

            [
                'title' => 'Rich Dad Poor Dad',
                'author' => 'Robert T. Kiyosaki',
                'category' => 'economics',
                'isbn' => '9786020333175',
                'publisher' => 'Plata Publishing',
                'published_year' => 1997,
                'description' => 'Lessons on financial literacy, investing, and building wealth.',
                'cover_image' => 'https://elibrary.bsi.ac.id/assets/images/buku/230349.jpg',
                'total_stock' => 6,
                'available_stock' => 6,
            ],

            [
                'title' => 'The Psychology of Money',
                'author' => 'Morgan Housel',
                'category' => 'economics',
                'isbn' => '9780857197689',
                'publisher' => 'Harriman House',
                'published_year' => 2020,
                'description' => 'Timeless lessons about wealth, greed, and happiness.',
                'cover_image' => 'https://m.media-amazon.com/images/I/71oAJY1LbcL._SY522_.jpg',
                'total_stock' => 5,
                'available_stock' => 4,
            ],

            [
                'title' => 'The Alchemist',
                'author' => 'Paulo Coelho',
                'category' => 'fiction',
                'isbn' => '9786020656069',
                'publisher' => 'HarperOne',
                'published_year' => 1988,
                'description' => 'A philosophical novel about following your dreams and destiny.',
                'cover_image' => 'https://cdn.gramedia.com/uploads/products/i-x2529hct.jpeg',
                'total_stock' => 4,
                'available_stock' => 4,
            ],

            [
                'title' => '1984',
                'author' => 'George Orwell',
                'category' => 'fiction',
                'isbn' => '9786020661988',
                'publisher' => 'Signet Classics',
                'published_year' => 1949,
                'description' => 'A dystopian novel about surveillance, control, and freedom.',
                'cover_image' => 'https://cdn.gramedia.com/uploads/items/1984_cov.jpg',
                'total_stock' => 4,
                'available_stock' => 4,
            ],

            [
                'title' => 'The Republic',
                'author' => 'Plato',
                'category' => 'philosophy',
                'isbn' => '9786230978388',
                'publisher' => 'Penguin Classics',
                'published_year' => 2007,
                'description' => 'One of the most influential works of philosophy and political theory.',
                'cover_image' => 'https://cdn.gramedia.com/uploads/products/ux0r98x5v9.jpg',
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
