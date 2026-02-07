<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Member History Report</title>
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
    <h1 class="text-3xl font-bold">Member History Report</h1>

    <form method="GET" class="bg-white p-4 rounded-lg shadow flex gap-2">
        <select name="member_id" onchange="this.form.submit()" class="flex-1 px-3 py-2 border border-gray-300 rounded-md">
            <option value="">-- Select a member --</option>
            @foreach ($members as $member)
                <option value="{{ $member->id }}" {{ $selectedMember?->id === $member->id ? 'selected' : '' }}>
                    {{ $member->name }}
                </option>
            @endforeach
        </select>
    </form>

    @if ($selectedMember)
        <div class="bg-blue-50 border border-blue-200 p-4 rounded-lg">
            <h2 class="text-lg font-semibold">{{ $selectedMember->name }}</h2>
            <div class="grid grid-cols-3 gap-4 mt-3 text-sm">
                <div>
                    <label class="text-gray-600">Member Since</label>
                    <p class="font-semibold">{{ $selectedMember->membership_date->format('M d, Y') }}</p>
                </div>
                <div>
                    <label class="text-gray-600">Total Loans</label>
                    <p class="font-semibold">{{ $loans->count() }}</p>
                </div>
                <div>
                    <label class="text-gray-600">Email</label>
                    <p class="font-semibold">{{ $selectedMember->email }}</p>
                </div>
            </div>
        </div>

        @if ($loans->count() > 0)
            <div class="bg-white rounded-lg shadow overflow-x-auto">
                <table class="w-full text-sm">
                    <thead>
                        <tr class="border-b bg-gray-50">
                            <th class="text-left py-3 px-4">Book Title</th>
                            <th class="text-left py-3 px-4">Checkout Date</th>
                            <th class="text-left py-3 px-4">Due Date</th>
                            <th class="text-left py-3 px-4">Return Date</th>
                            <th class="text-left py-3 px-4">Fine Amount</th>
                            <th class="text-left py-3 px-4">Fine Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($loans as $loan)
                            <tr class="border-b">
                                <td class="py-3 px-4">{{ $loan->bookCopy->book->title }}</td>
                                <td class="py-3 px-4">{{ $loan->checkout_date->format('M d, Y') }}</td>
                                <td class="py-3 px-4">{{ $loan->due_date->format('M d, Y') }}</td>
                                <td class="py-3 px-4">{{ $loan->return_date ? $loan->return_date->format('M d, Y') : '-' }}</td>
                                <td class="py-3 px-4">
                                    @if ($loan->fine)
                                        ${{ number_format($loan->fine->amount, 2) }}
                                    @else
                                        -
                                    @endif
                                </td>
                                <td class="py-3 px-4">
                                    @if ($loan->fine)
                                        <span class="px-2 py-1 rounded text-xs font-semibold 
                                            {{ $loan->fine->status === 'Paid' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                            {{ $loan->fine->status }}
                                        </span>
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
            <div class="bg-white p-6 rounded-lg shadow text-gray-500">
                No loans for this member
            </div>
        @endif
    @else
        <div class="bg-white p-6 rounded-lg shadow text-gray-500">
            Select a member to view their loan history
        </div>
    @endif
</div>
</body>
</html>