<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Book Report</h2>
    </x-slot>

    <div class="py-12">
        <div class="mx-auto max-w-7xl space-y-6 sm:px-6 lg:px-8">
            <div class="bg-white p-6 shadow-sm sm:rounded-lg">
                <form method="GET" action="{{ route('books.reports.index') }}" class="flex flex-wrap items-end gap-4">
                    <div>
                        <label for="start_date" class="block text-sm font-medium text-gray-700">Start date</label>
                        <input id="start_date" name="start_date" type="date" value="{{ old('start_date', $start_date) }}" class="mt-1 rounded-md border-gray-300">
                    </div>
                    <div>
                        <label for="end_date" class="block text-sm font-medium text-gray-700">End date</label>
                        <input id="end_date" name="end_date" type="date" value="{{ old('end_date', $end_date) }}" class="mt-1 rounded-md border-gray-300">
                    </div>
                    <button type="submit" class="rounded-md bg-indigo-600 px-4 py-2 text-sm font-semibold text-white">Filter</button>
                    <a href="{{ route('books.reports.pdf', request()->only('start_date', 'end_date')) }}" class="rounded-md bg-red-600 px-4 py-2 text-sm font-semibold text-white">Download PDF</a>
                    <a href="{{ route('books.reports.csv', request()->only('start_date', 'end_date')) }}" class="rounded-md bg-green-700 px-4 py-2 text-sm font-semibold text-white">Download CSV</a>
                </form>
                @if ($errors->any())
                    <div class="mt-4 text-sm text-red-600">{{ $errors->first() }}</div>
                @endif
            </div>

            <div class="bg-white shadow-sm sm:rounded-lg">
                <div class="border-b px-6 py-4 text-sm font-medium text-gray-700">{{ $book_count }} book(s) found</div>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium uppercase text-gray-500">Title</th>
                                <th class="px-6 py-3 text-left text-xs font-medium uppercase text-gray-500">Category</th>
                                <th class="px-6 py-3 text-left text-xs font-medium uppercase text-gray-500">Price</th>
                                <th class="px-6 py-3 text-left text-xs font-medium uppercase text-gray-500">Status</th>
                                <th class="px-6 py-3 text-left text-xs font-medium uppercase text-gray-500">Created</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            @forelse ($books as $book)
                                <tr>
                                    <td class="px-6 py-4 text-sm">{{ $book->bookTitle }}</td>
                                    <td class="px-6 py-4 text-sm">{{ $book->category }}</td>
                                    <td class="px-6 py-4 text-sm">{{ number_format($book->unitPrice, 2) }}</td>
                                    <td class="px-6 py-4 text-sm">{{ $book->availabilityStatus }}</td>
                                    <td class="px-6 py-4 text-sm">{{ $book->created_at->format('Y-m-d') }}</td>
                                </tr>
                            @empty
                                <tr><td colspan="5" class="px-6 py-8 text-center text-sm text-gray-500">No books found.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
