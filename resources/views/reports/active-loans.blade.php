<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Active Loans Report</title>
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
        <div class="space-y-6">
    <h1 class="text-3xl font-bold">Active Loans Report</h1>

    @if ($loans->count() > 0)
        <div class="bg-white rounded-lg shadow overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="border-b bg-gray-50">
                        <th class="text-left py-3 px-4">Book Title</th>
                        <th class="text-left py-3 px-4">Member Name</th>
                        <th class="text-left py-3 px-4">Checkout Date</th>
                        <th class="text-left py-3 px-4">Due Date</th>
                        <th class="text-left py-3 px-4">Days Remaining</th>
                        <th class="text-left py-3 px-4">Status</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($loans as $loan)
                        <tr class="border-b {{ $loan->isOverdue() ? 'bg-red-50' : '' }}">
                            <td class="py-3 px-4">{{ $loan->bookCopy->book->title }}</td>
                            <td class="py-3 px-4">{{ $loan->member->name }}</td>
                            <td class="py-3 px-4">{{ $loan->checkout_date->format('M d, Y') }}</td>
                            <td class="py-3 px-4 font-semibold {{ $loan->isOverdue() ? 'text-red-600' : '' }}">{{ $loan->due_date->format('M d, Y') }}</td>
                            <td class="py-3 px-4">
                                @if ($loan->isOverdue())
                                    <span class="text-red-600 font-semibold">{{ $loan->daysOverdue() }} days overdue</span>
                                @else
                                    {{ $loan->due_date->diffInDays(today()) }} days
                                @endif
                            </td>
                            <td class="py-3 px-4">
                                @if ($loan->isOverdue())
                                    <span class="px-2 py-1 rounded text-xs font-semibold bg-red-100 text-red-800">OVERDUE</span>
                                @else
                                    <span class="px-2 py-1 rounded text-xs font-semibold bg-green-100 text-green-800">On Time</span>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="text-sm text-gray-600">
            Total: {{ $loans->count() }} loans | Overdue: {{ $loans->filter(fn($l) => $l->isOverdue())->count() }}
        </div>
    @else
        <div class="bg-white p-6 rounded-lg shadow text-gray-500">
            No active loans
        </div>
    @endif
</div>
</body>
</html>