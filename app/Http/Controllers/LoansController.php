<?php

namespace App\Http\Controllers;

use App\Models\Fine;
use App\Models\Loan;
use App\Models\Member;
use App\Models\BookCopy;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;

class LoansController extends Controller
{
     public function index()
    {
        $loans = Loan::with(['member', 'bookCopy.book'])
            ->latest()
            ->paginate(15);
        return view('loans.index', compact('loans'));
    }

    public function create()
    {
        $members = Member::where('status', 'Active')->orderBy('name')->get();
        $availableCopies = BookCopy::where('status', 'Available')
            ->with('book')
            ->get();

        return view('loans.create', compact('members', 'availableCopies'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'member_id' => 'required|exists:members,id',
            'book_copy_id' => 'required|exists:book_copies,id',
        ]);

        $copy = BookCopy::find($validated['book_copy_id']);

        if ($copy->status !== 'Available') {
            return back()->withErrors([
                'book_copy_id' => 'This copy is not available',
            ]);
        }

        $loan = Loan::create([
            'member_id' => $validated['member_id'],
            'book_copy_id' => $validated['book_copy_id'],
            'checkout_date' => today(),
            'due_date' => today()->addDays(14),
        ]);

        $copy->update(['status' => 'Borrowed']);

        return redirect()->route('loans.show', $loan)->with('success', 'Book checked out successfully');
    }

    public function show(Loan $loan)
    {
        $loan->load(['member', 'bookCopy.book', 'fine']);
        return view('loans.show', compact('loan'));
    }

    public function returnBook(Request $request, Loan $loan): RedirectResponse
    {
        if (!$loan->isActive()) {
            return back()->withErrors([
                'return' => 'This loan has already been returned',
            ]);
        }

        // Check for unpaid fines
        if ($loan->fine && $loan->fine->status === 'Unpaid') {
            return back()->withErrors([
                'return' => 'Cannot return book with unpaid fine of $' . $loan->fine->amount,
            ]);
        }

        // Calculate fine if overdue
        if ($loan->isOverdue()) {
            $daysOverdue = $loan->daysOverdue();
            $amount = $daysOverdue * 1; // $1 per day

            Fine::create([
                'loan_id' => $loan->id,
                'amount' => $amount,
                'days_overdue' => $daysOverdue,
                'status' => 'Unpaid',
            ]);

            $loan->update(['return_date' => today()]);
            $loan->bookCopy->update(['status' => 'Available']);

            return redirect()->route('loans.show', $loan)
                ->with('warning', 'Book returned. Fine of $' . $amount . ' has been created for ' . $daysOverdue . ' overdue days');
        }

        // Return without fine
        $loan->update(['return_date' => today()]);
        $loan->bookCopy->update(['status' => 'Available']);

        return redirect()->route('loans.show', $loan)->with('success', 'Book returned successfully');
    }

    public function payFine(Fine $fine): RedirectResponse
    {
        $fine->update(['status' => 'Paid']);
        return redirect()->back()->with('success', 'Fine marked as paid');
    }
}
