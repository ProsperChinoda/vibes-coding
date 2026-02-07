<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Member: {{ $member->name }}</title>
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
        <div class="max-w-2xl">
    <h1 class="text-2xl font-bold mb-6">Edit Member</h1>

    <form action="{{ route('members.update', $member) }}" method="POST" class="bg-white p-6 rounded-lg shadow space-y-4">
        @csrf
        @method('PUT')

        <div>
            <label for="name" class="block text-sm font-medium text-gray-700">Full Name</label>
            <input type="text" id="name" name="name" required class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500" value="{{ old('name', $member->name) }}">
        </div>

        <div>
            <label for="email" class="block text-sm font-medium text-gray-700">Email</label>
            <input type="email" id="email" name="email" required class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500" value="{{ old('email', $member->email) }}">
        </div>

        <div>
            <label for="phone" class="block text-sm font-medium text-gray-700">Phone</label>
            <input type="tel" id="phone" name="phone" required class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500" value="{{ old('phone', $member->phone) }}">
        </div>

        <div>
            <label for="status" class="block text-sm font-medium text-gray-700">Status</label>
            <select id="status" name="status" required class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                <option value="Active" {{ old('status', $member->status) === 'Active' ? 'selected' : '' }}>Active</option>
                <option value="Inactive" {{ old('status', $member->status) === 'Inactive' ? 'selected' : '' }}>Inactive</option>
            </select>
            <p class="text-sm text-gray-500 mt-1">Note: Cannot inactivate if member has active loans or unpaid fines</p>
        </div>

        <div class="flex gap-2">
            <button type="submit" class="flex-1 bg-blue-600 text-white py-2 rounded-md hover:bg-blue-700">Update</button>
            <a href="{{ route('members.show', $member) }}" class="flex-1 bg-gray-300 text-gray-800 py-2 rounded-md text-center hover:bg-gray-400">Cancel</a>
        </div>
    </form>
</div>
</body>
</html>