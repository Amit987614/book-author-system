<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Book;
use App\Http\Requests\StoreBookRequest;
use App\Http\Requests\UpdateBookRequest;

class BookController extends Controller
{
    /**
     * Display a listing of the resource.
     */
        public function index()
    {
        return response()->json([
            'data' => Book::with('author')->latest()->get()
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreBookRequest $request)
{
    $book = Book::create($request->validated());

    return response()->json([
        'message' => 'Book created successfully',
        'data' => $book
    ], 201);
}

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        return Book::with('author')->findOrFail($id);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateBookRequest $request, Book $book)
{
    $book->update($request->validated());

    return response()->json([
        'message' => 'Book updated successfully',
        'data' => $book
    ]);
}

    /**
     * Remove the specified resource from storage.
     */
        public function destroy(Book $book)
    {
        $book = Book::find($id);

        if (!$book) {
            return response()->json([
                'message' => 'Book not found'
            ], 404);
        }

        $book->delete();

        return response()->json([
            'message' => 'Book deleted successfully'
        ]);
    }
}
