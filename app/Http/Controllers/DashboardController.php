<?php

namespace App\Http\Controllers;

use App\Models\Loan;
use Illuminate\View\View;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class DashboardController extends Controller
{
    public function index(): View
    {
         $activeLoans = Loan::with(['member', 'bookCopy.book'])
            ->whereNull('return_date')
            ->orderBy('due_date', 'asc')
            ->get();

        $overdueCount = $activeLoans->filter(fn($loan) => $loan->isOverdue())->count();

        return view('dashboard', [
            'activeLoans' => $activeLoans,
            'overdueCount' => $overdueCount,
        ]);
    }

}