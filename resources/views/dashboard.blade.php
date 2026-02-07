<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50">
    
        <nav class="bg-blue-600 text-white shadow">
            <div class="max-w-7xl mx-auto px-4 py-4">
                <div class="flex justify-between items-center">
                    <div class="flex items-center gap-8">
                        <a href="" class="text-xl font-bold">Library System</a>
                        <div class="hidden md:flex gap-4">
                           <a href="{{ route('dashboard') }}" class="hover:text-blue-200">Dashboard</a>
                            <a href="{{ route('members.index') }}" class="hover:text-blue-200">Members</a>
                            <a href="{{ route('books.index') }}" class="hover:text-blue-200">Books</a>
                            <a href="{{ route('loans.index') }}" class="hover:text-blue-200">Loans</a>
                            <a href="{{ route('reports.activeLoans') }}" class="hover:text-blue-200">Reports</a>
                        </div>
                    </div>
                    <form action="" method="POST" class="inline">
                        @csrf
                        <button class="hover:text-blue-200">Logout</button>
                    </form>
                </div>
            </div>
        </nav>
    
<div class="space-y-6">
    <h1 class="text-3xl font-bold">Dashboard</h1>

 <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <div class="bg-white p-6 rounded-lg shadow">
            <h2 class="text-xl font-semibold mb-2">Active Loans</h2>
            <p class="text-3xl font-bold text-blue-600">{{ $activeLoans->count() }}</p>
        </div>

        <div class="bg-white p-6 rounded-lg shadow">
            <h2 class="text-xl font-semibold mb-2">Overdue Books</h2>
            <p class="text-3xl font-bold {{ $overdueCount > 0 ? 'text-red-600' : 'text-green-600' }}">{{ $overdueCount }}</p>
        </div>
    </div>

    <div class="bg-white p-6 rounded-lg shadow">
        <h2 class="text-xl font-semibold mb-4">Recent Loans (Sorted by Due Date)</h2>
        
        @if ($activeLoans->count() > 0)
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead>
                        <tr class="border-b">
                            <th class="text-left py-2 px-2">Book</th>
                            <th class="text-left py-2 px-2">Member</th>
                            <th class="text-left py-2 px-2">Checkout Date</th>
                            <th class="text-left py-2 px-2">Due Date</th>
                            <th class="text-left py-2 px-2">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($activeLoans->take(10) as $loan)
                            <tr class="border-b {{ $loan->isOverdue() ? 'bg-red-50' : '' }}">
                                <td class="py-2 px-2">{{ $loan->bookCopy->book->title }}</td>
                                <td class="py-2 px-2">{{ $loan->member->name }}</td>
                                <td class="py-2 px-2">{{ $loan->checkout_date->format('M d, Y') }}</td>
                                <td class="py-2 px-2">{{ $loan->due_date->format('M d, Y') }}</td>
                                <td class="py-2 px-2">
                                    @if ($loan->isOverdue())
                                        <span class="bg-red-100 text-red-800 px-2 py-1 rounded text-xs">Overdue</span>
                                    @else
                                        <span class="bg-green-100 text-green-800 px-2 py-1 rounded text-xs">On Time</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <p class="text-gray-500">No active loans</p>
        @endif
    </div>
</div>
</body>
</html>