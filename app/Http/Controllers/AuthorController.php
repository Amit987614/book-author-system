<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Author;
use App\Http\Requests\StoreAuthorRequest;
use App\Http\Requests\UpdateAuthorRequest;

class AuthorController extends Controller
{
    /**
     * Display a listing of the resource.
     */
        public function index()
    {
        return response()->json([
            'data' => Author::with('books')->latest()->get()
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreAuthorRequest $request)
    {
        $author = Author::create($request->validated());

        return response()->json([
            'message' => 'Author created successfully',
            'data' => $author
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        return Author::with('books')->findOrFail($id);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateAuthorRequest $request, Author $author)
{
    $author->update($request->validated());

    return response()->json([
        'message' => 'Author updated successfully',
        'data' => $author
    ]);
}

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        Author::findOrFail($id)->delete();

        return response()->json([
            'message' => 'Author deleted successfully'
        ]);
    }
}
