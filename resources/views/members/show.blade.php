<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Library Management System')</title>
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
        <br><div class="space-y-6">
    <div class="flex justify-between items-start">
        <div>
            <h1 class="text-3xl font-bold">{{ $member->name }}</h1>
            <p class="text-gray-600">Member since {{ $member->membership_date->format('M d, Y') }}</p>
        </div>
        <a href="{{ route('members.edit', $member) }}" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">Edit</a>
    </div>

    <div class="bg-white p-6 rounded-lg shadow space-y-4">
        <div>
            <label class="text-sm font-medium text-gray-600">Email</label>
            <p class="text-lg">{{ $member->email }}</p>
        </div>
        <div>
            <label class="text-sm font-medium text-gray-600">Phone</label>
            <p class="text-lg">{{ $member->phone }}</p>
        </div>
        <div>
            <label class="text-sm font-medium text-gray-600">Status</label>
            <p class="text-lg">
                <span class="px-2 py-1 rounded text-sm font-semibold {{ $member->status === 'Active' ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-800' }}">
                    {{ $member->status }}
                </span>
            </p>
        </div>
    </div>

    <div class="bg-white p-6 rounded-lg shadow">
        <h2 class="text-xl font-semibold mb-4">Loan History</h2>
        
        @if ($member->loans->count() > 0)
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead>
                        <tr class="border-b">
                            <th class="text-left py-2 px-2">Book</th>
                            <th class="text-left py-2 px-2">Checkout</th>
                            <th class="text-left py-2 px-2">Due</th>
                            <th class="text-left py-2 px-2">Returned</th>
                            <th class="text-left py-2 px-2">Fine</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($member->loans as $loan)
                            <tr class="border-b">
                                <td class="py-2 px-2">{{ $loan->bookCopy->book->title }}</td>
                                <td class="py-2 px-2">{{ $loan->checkout_date->format('M d, Y') }}</td>
                                <td class="py-2 px-2">{{ $loan->due_date->format('M d, Y') }}</td>
                                <td class="py-2 px-2">{{ $loan->return_date ? $loan->return_date->format('M d, Y') : 'Not returned' }}</td>
                                <td class="py-2 px-2">
                                    @if ($loan->fine)
                                        <div class="text-xs">
                                            <div>${{ number_format($loan->fine->amount, 2) }}</div>
                                            <div class="text-gray-500">{{ $loan->fine->status }}</div>
                                        </div>
                                    @else
                                        -
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <p class="text-gray-500">No loans yet</p>
        @endif
    </div>
</div>
</body>
</html>