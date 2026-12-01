<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Book Inventory Report</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 11px; color: #111827; }
        h1 { font-size: 20px; margin-bottom: 4px; }
        .meta { color: #4b5563; margin-bottom: 16px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #d1d5db; padding: 6px; text-align: left; }
        th { background: #f3f4f6; }
    </style>
</head>
<body>
    <h1>Book Inventory Report</h1>
    <div class="meta">
        {{ $book_count }} book(s)
        @if ($start_date) from {{ $start_date }} @endif
        @if ($end_date) through {{ $end_date }} @endif
    </div>
    <table>
        <thead>
            <tr>
                <th>Title</th>
                <th>Author</th>
                <th>Category</th>
                <th>Price</th>
                <th>Status</th>
                <th>Created</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($books as $book)
                <tr>
                    <td>{{ $book->bookTitle }}</td>
                    <td>{{ $book->author }}</td>
                    <td>{{ $book->category }}</td>
                    <td>{{ number_format($book->unitPrice, 2) }}</td>
                    <td>{{ $book->availabilityStatus }}</td>
                    <td>{{ $book->created_at->format('Y-m-d') }}</td>
                </tr>
            @empty
                <tr><td colspan="6">No books found.</td></tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>
