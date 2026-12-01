<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Edit Book') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <form method="POST" action="{{ route('books.update', $book) }}" class="space-y-6">
                        @csrf
                        @method('PUT')

                        <div>
                            <label for="bookTitle" class="block text-sm font-medium text-gray-700">Title</label>
                            <input id="bookTitle" name="bookTitle" type="text"
                                value="{{ old('bookTitle', $book->bookTitle) }}" required
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                            @error('bookTitle')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="author" class="block text-sm font-medium text-gray-700">Author</label>
                            <input id="author" name="author" type="text"
                                value="{{ old('author', $book->author) }}" required
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                            @error('author')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="category" class="block text-sm font-medium text-gray-700">Category</label>
                            <input id="category" name="category" type="text"
                                value="{{ old('category', $book->category) }}" required
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                            @error('category')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="unitPrice" class="block text-sm font-medium text-gray-700">Price</label>
                            <input id="unitPrice" name="unitPrice" type="number" step="0.01" min="0"
                                value="{{ old('unitPrice', $book->unitPrice) }}" required
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                            @error('unitPrice')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="availabilityStatus" class="block text-sm font-medium text-gray-700">Status</label>
                            <select id="availabilityStatus" name="availabilityStatus" required
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                                <option value="Available"
                                    @selected(old('availabilityStatus', $book->availabilityStatus) === 'Available')>Available</option>
                                <option value="Unavailable"
                                    @selected(old('availabilityStatus', $book->availabilityStatus) === 'Unavailable')>Unavailable</option>
                            </select>
                            @error('availabilityStatus')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="description" class="block text-sm font-medium text-gray-700">Description</label>
                            <textarea id="description" name="description" rows="4" required
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">{{ old('description', $book->description) }}</textarea>
                            @error('description')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="flex justify-end">
                            <button type="submit"
                                class="rounded-md bg-indigo-600 px-4 py-2 text-sm font-semibold text-white hover:bg-indigo-500">
                                Update Book
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
