<?php

namespace App\Http\Controllers;

use App\Models\book;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Response;
use Illuminate\Support\Collection;

class bookReports extends Controller
{
    public function index(Request $request)
    {
        $data = $this->getReportData($request);

        return view('books.reports.index', $data);
    }

    public function exportpdf(Request $request)
    {
        $data = $this->getReportData($request);
        $pdf = Pdf::loadView('books.reports.pdf', $data)
            ->setPaper('a4', 'portrait');

        return $pdf->download('book-report.pdf');
    }

    public function exportcsv(Request $request)
    {
        $data = $this->getReportData($request);
        $csv = $this->csvText($data['books']);

        return Response::make($csv, 200, [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="book-report.csv"',
        ]);
    }

    public function getReportData(Request $request): array
    {
        $endDateRules = ['nullable', 'date_format:Y-m-d'];
        if ($request->filled('start_date')) {
            $endDateRules[] = 'after_or_equal:start_date';
        }

        $validated = $request->validate([
            'start_date' => ['nullable', 'date_format:Y-m-d'],
            'end_date' => $endDateRules,
        ]);

        $startDate = $validated['start_date'] ?? null;
        $endDate = $validated['end_date'] ?? null;

        $query = book::query();

        if ($startDate) {
            $query->whereDate('created_at', '>=', $startDate);
        }

        if ($endDate) {
            $query->whereDate('created_at', '<=', $endDate);
        }

        $books = $query->latest()->orderByDesc('id')->get();

        return [
            'books' => $books,
            'start_date' => $startDate,
            'end_date' => $endDate,
            'book_count' => $books->count(),
        ];
    }

    private function csvText(Collection $books): string
    {
        $handle = fopen('php://temp', 'r+');
        fputcsv($handle, ['book Name', 'Category', 'Description', 'Unit Price', 'Stock Status', 'Created At']);

        foreach ($books as $book) {
            fputcsv($handle, [
                $book->bookTitle,
                $book->category,
                $book->description,
                $book->unitPrice,
                $book->availabilityStatus,
                $book->created_at,
            ]);
        }

        rewind($handle);
        $csv = stream_get_contents($handle);
        fclose($handle);

        return $csv ?: '';
    }
}