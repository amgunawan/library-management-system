<?php

namespace App\Listeners;

use Illuminate\Auth\Events\Login;
use Illuminate\Support\Facades\DB;

class UpdateLoanStatus
{
    public function handle(Login $event): void
    {
        DB::table('loans')
            ->where('status', 'borrowed')
            ->whereDate('due_date', '<', today())
            ->update([
                'status' => 'late'
            ]);
    }
}
