<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Book Inventory Management') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="mx-auto max-w-7xl space-y-6 sm:px-6 lg:px-8">
            @if (session('Success'))
                <div class="rounded-md bg-green-100 px-4 py-3 text-green-800">
                    {{ session('Success') }}
                </div>
            @endif

            <div class="flex items-center justify-end gap-3">
                <a href="{{ route('books.reports.index') }}" class="rounded-md bg-gray-700 px-4 py-2 text-sm font-semibold text-white hover:bg-gray-600">
                    Reports
                </a>
                <a href="{{ route('books.create') }}" class="rounded-md bg-indigo-600 px-4 py-2 text-sm font-semibold text-white hover:bg-indigo-500">
                    Add Book
                </a>
            </div>

            <div class="overflow-hidden bg-white shadow-sm sm:rounded-lg">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium uppercase text-gray-500">Title</th>
                                <th class="px-6 py-3 text-left text-xs font-medium uppercase text-gray-500">Author</th>
                                <th class="px-6 py-3 text-left text-xs font-medium uppercase text-gray-500">Category</th>
                                <th class="px-6 py-3 text-left text-xs font-medium uppercase text-gray-500">Price</th>
                                <th class="px-6 py-3 text-left text-xs font-medium uppercase text-gray-500">Status</th>
                                <th class="px-6 py-3 text-right text-xs font-medium uppercase text-gray-500">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200 bg-white">
                            @forelse ($book as $item)
                                <tr>
                                    <td class="px-6 py-4 text-sm font-medium text-gray-900">{{ $item->bookTitle }}</td>
                                    <td class="px-6 py-4 text-sm text-gray-600">{{ $item->author }}</td>
                                    <td class="px-6 py-4 text-sm text-gray-600">{{ $item->category }}</td>
                                    <td class="px-6 py-4 text-sm text-gray-600">{{ number_format($item->unitPrice, 2) }}</td>
                                    <td class="px-6 py-4 text-sm text-gray-600">{{ $item->availabilityStatus }}</td>
                                    <td class="px-6 py-4 text-right text-sm">
                                        <a href="{{ route('books.show', $item) }}" class="text-indigo-600 hover:text-indigo-900">View</a>
                                        <a href="{{ route('books.edit', $item) }}" class="ml-3 text-indigo-600 hover:text-indigo-900">Edit</a>
                                        <form action="{{ route('books.destroy', $item) }}" method="POST" class="inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="ml-3 text-red-600 hover:text-red-900" onclick="return confirm('Delete this book?')">Delete</button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="px-6 py-8 text-center text-sm text-gray-500">No books found.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
