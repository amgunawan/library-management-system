<?php

namespace Database\Seeders;

use App\Models\Loan;
use Illuminate\Database\Seeder;

class LoanSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Loan::create([
            'user_id' => 2,
            'book_id' => 7,
            'loan_date' => now(),
            'due_date' => now()->addDays(7),
            'status' => 'borrowed'
        ]);
    }
}
