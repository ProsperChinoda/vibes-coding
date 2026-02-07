<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Members List</title>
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
    <div class="flex justify-between items-center">
        <h1 class="text-3xl font-bold">Members</h1>
        <a href="{{ route('members.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">Add Member</a>
    </div>

    @if ($members->count() > 0)
        <div class="bg-white rounded-lg shadow overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="border-b bg-gray-50">
                        <th class="text-left py-3 px-4">Name</th>
                        <th class="text-left py-3 px-4">Email</th>
                        <th class="text-left py-3 px-4">Phone</th>
                        <th class="text-left py-3 px-4">Membership Date</th>
                        <th class="text-left py-3 px-4">Status</th>
                        <th class="text-left py-3 px-4">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($members as $member)
                        <tr class="border-b">
                            <td class="py-3 px-4">{{ $member->name }}</td>
                            <td class="py-3 px-4">{{ $member->email }}</td>
                            <td class="py-3 px-4">{{ $member->phone }}</td>
                            <td class="py-3 px-4">{{ $member->membership_date->format('M d, Y') }}</td>
                            <td class="py-3 px-4">
                                <span class="px-2 py-1 rounded text-xs font-semibold {{ $member->status === 'Active' ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-800' }}">
                                    {{ $member->status }}
                                </span>
                            </td>
                            <td class="py-3 px-4">
                                <a href="{{ route('members.show', $member) }}" class="text-blue-600 hover:underline">View</a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        {{ $members->links() }}
    @else
        <div class="bg-white p-6 rounded-lg shadow text-gray-500">
            No members found
        </div>
    @endif
</div>
</body>
</html>