<?php

namespace App\Http\Controllers;

use App\Models\book;
use Illuminate\Http\Request;

class BookController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $book = book::latest()->get();
        return view("books.index", compact("book"));
    }
        
        /**
         * Show the form for creating a new resource.
        */
    public function create()
    {
        return view("books.create");
        
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'bookTitle' => 'required|string|max:255',
            'author' => 'required|string|max:255',
            'category' => 'required|string|max:255',
            'unitPrice' => 'required|numeric|min:0',
            'description' => 'required|string',
            'availabilityStatus' => 'required|string|max:255',
        ]);

        book::create($validated);

        return redirect()->route('books.index')->with('Success', 'Book added successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(book $book)
    {
        return view("books.show", compact("book"));
    }
        
        /**
         * Show the form for editing the specified resource.
        */
    public function edit(book $book)
    {
        return view("books.edit", compact("book"));
    }
        
        /**
         * Update the specified resource in storage.
        */
    public function update(Request $request, book $book)
    {
        $validated = $request->validate([
            'bookTitle' => 'required|string|max:255',
            'author' => 'required|string|max:255',
            'category' => 'required|string|max:255',
            'unitPrice' => 'required|numeric|min:0',
            'description' => 'required|string',
            'availabilityStatus' => 'required|string|max:255',
        ]);

        $book->update($validated);

        return redirect()->route('books.index')->with('Success', 'Book updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
    */
    public function destroy(book $book)
    {
        $book->delete();

        return redirect()->route('books.index')->with('Success', 'Book deleted successfully.');
    }
}
