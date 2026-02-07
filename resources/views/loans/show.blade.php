<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Loan Details</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50">
    
        <nav class="bg-blue-600 text-white shadow">
            <div class="max-w-7xl mx-auto px-4 py-4">
                <div class="flex justify-between items-center">
                    <div class="flex items-center gap-8">
                        <a href="" class="text-xl font-bold">Library System</a>
                        <div class="hidden md:flex gap-4">
                            <a href="" class="hover:text-blue-200">Dashboard</a>
                            <a href="" class="hover:text-blue-200">Members</a>
                            <a href="{{ route('books.index') }}" class="hover:text-blue-200">Books</a>
                            <a href="" class="hover:text-blue-200">Loans</a>
                            <a href="" class="hover:text-blue-200">Reports</a>
                        </div>
                    </div>
                    <form action="" method="POST" class="inline">
                        @csrf
                        <button class="hover:text-blue-200">Logout</button>
                    </form>
                </div>
            </div>
        </nav>
        <br>
        <h1 class="text-3xl font-bold">Loan Details</h1>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <div class="bg-white p-6 rounded-lg shadow">
            <h2 class="text-lg font-semibold mb-4">Book</h2>
            <div class="space-y-2">
                <div>
                    <label class="text-sm text-gray-600">Title</label>
                    <p class="text-lg">{{ $loan->bookCopy->book->title }}</p>
                </div>
                <div>
                    <label class="text-sm text-gray-600">Author</label>
                    <p class="text-lg">{{ $loan->bookCopy->book->author }}</p>
                </div>
                <div>
                    <label class="text-sm text-gray-600">Barcode</label>
                    <p class="text-lg">{{ $loan->bookCopy->barcode }}</p>
                </div>
            </div>
        </div>

        <div class="bg-white p-6 rounded-lg shadow">
            <h2 class="text-lg font-semibold mb-4">Member</h2>
            <div class="space-y-2">
                <div>
                    <label class="text-sm text-gray-600">Name</label>
                    <p class="text-lg">{{ $loan->member->name }}</p>
                </div>
                <div>
                    <label class="text-sm text-gray-600">Email</label>
                    <p class="text-lg">{{ $loan->member->email }}</p>
                </div>
                <div>
                    <label class="text-sm text-gray-600">Phone</label>
                    <p class="text-lg">{{ $loan->member->phone }}</p>
                </div>
            </div>
        </div>
    </div>

    <div class="bg-white p-6 rounded-lg shadow">
        <h2 class="text-lg font-semibold mb-4">Loan Information</h2>
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
            <div>
                <label class="text-sm text-gray-600">Checkout Date</label>
                <p class="text-lg">{{ $loan->checkout_date->format('M d, Y') }}</p>
            </div>
            <div>
                <label class="text-sm text-gray-600">Due Date</label>
                <p class="text-lg {{ $loan->isOverdue() ? 'text-red-600 font-semibold' : '' }}">{{ $loan->due_date->format('M d, Y') }}</p>
            </div>
            <div>
                <label class="text-sm text-gray-600">Return Date</label>
                <p class="text-lg">{{ $loan->return_date ? $loan->return_date->format('M d, Y') : 'Not returned' }}</p>
            </div>
            <div>
                <label class="text-sm text-gray-600">Status</label>
                <p class="text-lg">
                    @if ($loan->return_date)
                        <span class="inline-block px-2 py-1 rounded text-sm font-semibold bg-gray-100 text-gray-800">Returned</span>
                    @elseif ($loan->isOverdue())
                        <span class="inline-block px-2 py-1 rounded text-sm font-semibold bg-red-100 text-red-800">Overdue</span>
                    @else
                        <span class="inline-block px-2 py-1 rounded text-sm font-semibold bg-green-100 text-green-800">Active</span>
                    @endif
                </p>
            </div>
        </div>
    </div>

    @if ($loan->fine)
        <div class="bg-yellow-50 border border-yellow-200 p-6 rounded-lg">
            <h2 class="text-lg font-semibold mb-4">Fine Information</h2>
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                <div>
                    <label class="text-sm text-gray-600">Amount</label>
                    <p class="text-lg font-semibold text-red-600">${{ number_format($loan->fine->amount, 2) }}</p>
                </div>
                <div>
                    <label class="text-sm text-gray-600">Days Overdue</label>
                    <p class="text-lg">{{ $loan->fine->days_overdue }}</p>
                </div>
                <div>
                    <label class="text-sm text-gray-600">Status</label>
                    <p class="text-lg">
                        <span class="inline-block px-2 py-1 rounded text-sm font-semibold 
                            {{ $loan->fine->status === 'Paid' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                            {{ $loan->fine->status }}
                        </span>
                    </p>
                </div>
                @if ($loan->fine->status === 'Unpaid')
                    <div>
                        <form action="{{ route('fines.pay', $loan->fine) }}" method="POST" class="inline">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700">Pay Fine</button>
                        </form>
                    </div>
                @endif
            </div>
        </div>
    @endif

    @if ($loan->isActive())
        <div class="flex gap-2">
            <form action="{{ route('loans.return', $loan) }}" method="POST" class="inline">
                @csrf
                @method('PATCH')
                <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded hover:bg-blue-700">Return Book</button>
            </form>
            <a href="{{ route('loans.index') }}" class="bg-gray-300 text-gray-800 px-6 py-2 rounded hover:bg-gray-400">Back</a>
        </div>
    @else
        <div class="flex gap-2">
            <a href="{{ route('loans.index') }}" class="bg-gray-300 text-gray-800 px-6 py-2 rounded hover:bg-gray-400">Back to Loans</a>
        </div>
    @endif
</div>
</body>
</html>