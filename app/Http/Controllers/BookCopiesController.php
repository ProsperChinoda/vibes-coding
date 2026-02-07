<?php

namespace App\Http\Controllers;

use App\Models\BookCopy;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;

class BookCopiesController extends Controller
{
     public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'book_id' => 'required|exists:books,id',
            'barcode' => 'required|string|unique:book_copies',
        ]);

        BookCopy::create($validated);
        return redirect()->back()->with('success', 'Book copy added successfully');
    }

    public function updateStatus(Request $request, BookCopy $copy): RedirectResponse
    {
        $validated = $request->validate([
            'status' => 'required|in:Available,Borrowed,Lost',
        ]);

        $copy->update($validated);
        return redirect()->back()->with('success', 'Copy status updated successfully');
    }

    public function destroy(BookCopy $copy): RedirectResponse
    {
        $copy->delete();
        return redirect()->back()->with('success', 'Copy deleted successfully');
    }
}
