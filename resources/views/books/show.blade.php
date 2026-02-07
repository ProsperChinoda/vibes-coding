<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Book: {{ $book->title }}</title>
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
    <div class="flex justify-between items-start">
        <div>
            <h1 class="text-3xl font-bold">{{ $book->title }}</h1>
            <p class="text-gray-600">by {{ $book->author }}</p>
        </div>
        <div class="flex gap-2">
            <a href="{{ route('books.edit', $book) }}" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">Edit</a>
            @if ($book->canDelete())
                <form action="{{ route('books.destroy', $book) }}" method="POST" class="inline" onsubmit="return confirm('Delete this book?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="bg-red-600 text-white px-4 py-2 rounded hover:bg-red-700">Delete</button>
                </form>
            @endif
        </div>
    </div>

    <div class="bg-white p-6 rounded-lg shadow space-y-4">
        <div>
            <label class="text-sm font-medium text-gray-600">ISBN</label>
            <p class="text-lg">{{ $book->isbn }}</p>
        </div>
        <div>
            <label class="text-sm font-medium text-gray-600">Publisher</label>
            <p class="text-lg">{{ $book->publisher }}</p>
        </div>
        <div>
            <label class="text-sm font-medium text-gray-600">Publication Year</label>
            <p class="text-lg">{{ $book->publication_year }}</p>
        </div>
        <div>
            <label class="text-sm font-medium text-gray-600">Genre</label>
            <p class="text-lg">{{ $book->genre }}</p>
        </div>
    </div>

    <div class="bg-white p-6 rounded-lg shadow">
        <h2 class="text-xl font-semibold mb-4">Book Copies ({{ $book->copies->count() }})</h2>

        @if ($book->copies->count() > 0)
            <div class="overflow-x-auto mb-4">
                <table class="w-full text-sm">
                    <thead>
                        <tr class="border-b">
                            <th class="text-left py-2 px-2">Barcode</th>
                            <th class="text-left py-2 px-2">Status</th>
                            <th class="text-left py-2 px-2">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($book->copies as $copy)
                            <tr class="border-b">
                                <td class="py-2 px-2">{{ $copy->barcode }}</td>
                                <td class="py-2 px-2">
                                    <span class="px-2 py-1 rounded text-xs font-semibold
                                        @if ($copy->status === 'Available') bg-green-100 text-green-800
                                        @elseif ($copy->status === 'Borrowed') bg-yellow-100 text-yellow-800
                                        @else bg-red-100 text-red-800 @endif">
                                        {{ $copy->status }}
                                    </span>
                                </td>
                                <td class="py-2 px-2">
                                    <form action="{{ route('book-copies.destroy', $copy) }}" method="POST" class="inline" onsubmit="return confirm('Delete this copy?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-red-600 hover:underline text-xs">Delete</button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <p class="text-gray-500 mb-4">No copies yet</p>
        @endif

        <form action="{{ route('book-copies.store') }}" method="POST" class="space-y-3">
            @csrf
            <input type="hidden" name="book_id" value="{{ $book->id }}">
            <div class="flex gap-2">
                <input type="text" name="barcode" placeholder="New Copy Barcode" required class="flex-1 px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                <button type="submit" class="bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700">Add Copy</button>
            </div>
        </form>
    </div>
</div>
</body>
</html>