<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Book Details') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 space-y-4">
                    <dl class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                        <div><dt class="text-sm font-medium text-gray-500">Title</dt><dd class="mt-1">{{ $book->bookTitle }}</dd></div>
                        <div><dt class="text-sm font-medium text-gray-500">Author</dt><dd class="mt-1">{{ $book->author }}</dd></div>
                        <div><dt class="text-sm font-medium text-gray-500">Category</dt><dd class="mt-1">{{ $book->category }}</dd></div>
                        <div><dt class="text-sm font-medium text-gray-500">Unit Price</dt><dd class="mt-1">{{ number_format($book->unitPrice, 2) }}</dd></div>
                        <div><dt class="text-sm font-medium text-gray-500">Availability</dt><dd class="mt-1">{{ $book->availabilityStatus }}</dd></div>
                        <div class="sm:col-span-2"><dt class="text-sm font-medium text-gray-500">Description</dt><dd class="mt-1">{{ $book->description }}</dd></div>
                    </dl>
                    <div class="flex gap-3 pt-4">
                        <a href="{{ route('books.edit', $book) }}" class="rounded-md bg-indigo-600 px-4 py-2 text-sm font-semibold text-white">Edit</a>
                        <a href="{{ route('books.index') }}" class="rounded-md border px-4 py-2 text-sm font-semibold text-gray-700">Back</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
