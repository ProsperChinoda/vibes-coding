<?php

namespace App\Http\Controllers;

use App\Models\Loan;
use App\Models\Member;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class ReportsController extends Controller
{
     public function activeLoans()
    {
        $loans = Loan::with(['member', 'bookCopy.book'])
            ->whereNull('return_date')
            ->orderBy('due_date', 'asc')
            ->get();

        return view('reports.active-loans', compact('loans'));
    }

    public function memberHistory()
    {
        $members = Member::all();
        $selectedMember = null;
        $loans = collect();

        if (request('member_id')) {
            $selectedMember = Member::find(request('member_id'));
            if ($selectedMember) {
                $loans = $selectedMember->loans()
                    ->with(['bookCopy.book', 'fine'])
                    ->latest('checkout_date')
                    ->get();
            }
        }

        return view('reports.member-history', compact('members', 'selectedMember', 'loans'));
    }
}
