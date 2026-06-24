<?php

namespace App\Http\Controllers;

class AdminLoanController extends Controller
{
    public function index()
    {
        return view('admin.loan-transactions');
    }
}
