<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class LoanSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('loans')->insert([
            [
                'user_id' => 3,
                'book_id' => 3,
                'loan_date' => now()->subDay()->subDays(7),
                'due_date' => now()->subDay(),
                'status' => 'late',
                'created_at' => now()->subDay()->subDays(7),
                'updated_at' => now()->subDay()->subDays(7),
            ],
            [
                'user_id' => 3,
                'book_id' => 4,
                'loan_date' => now()->subDays(2),
                'due_date' => now()->subDays(2)->addDays(7),
                'status' => 'returned',
                'created_at' => now()->subDays(2),
                'updated_at' => now()->subDays(2),
            ],
            [
                'user_id' => 3,
                'book_id' => 7,
                'loan_date' => now(),
                'due_date' => now()->addDays(7),
                'status' => 'borrowed',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'user_id' => 2,
                'book_id' => 1,
                'loan_date' => now(),
                'due_date' => now()->subDays(7),
                'status' => 'borrowed',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'user_id' => 2,
                'book_id' => 5,
                'loan_date' => now(),
                'due_date' => now()->subDays(7),
                'status' => 'borrowed',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'user_id' => 2,
                'book_id' => 4,
                'loan_date' => now(),
                'due_date' => now()->subDays(7),
                'status' => 'borrowed',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'user_id' => 2,
                'book_id' => 9,
                'loan_date' => now(),
                'due_date' => now()->subDays(7),
                'status' => 'borrowed',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'user_id' => 4,
                'book_id' => 6,
                'loan_date' => now(),
                'due_date' => now()->subDays(7),
                'status' => 'borrowed',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'user_id' => 4,
                'book_id' => 12,
                'loan_date' => now(),
                'due_date' => now()->subDays(7),
                'status' => 'borrowed',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'user_id' => 4,
                'book_id' => 7,
                'loan_date' => now(),
                'due_date' => now()->subDays(7),
                'status' => 'borrowed',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
