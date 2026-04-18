<?php

namespace App\Http\Controllers;

use App\Models\Book;
use Illuminate\Http\Request;

class BookController extends Controller
{
    // GET ALL
    public function index()
    {
        return response()->json([
            'status' => 'success',
            'data' => Book::all()
        ]);
    }

    // STORE (CREATE + VALIDASI)
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'author' => 'required|string|max:255',
            'year' => 'required|integer',
        ]);

        $book = Book::create($request->all());

        return response()->json([
            'status' => 'success',
            'message' => 'Book created',
            'data' => $book
        ], 201);
    }

    // SHOW
    public function show(Book $book)
    {
        return response()->json([
            'status' => 'success',
            'data' => $book
        ]);
    }

    // UPDATE (VALIDASI)
    public function update(Request $request, Book $book)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'author' => 'required|string|max:255',
            'year' => 'required|integer',
        ]);

        $book->update($request->all());

        return response()->json([
            'status' => 'success',
            'message' => 'Book updated',
            'data' => $book
        ]);
    }

    // DELETE
    public function destroy(Book $book)
    {
        $book->delete();

        return response()->json([
            'status' => 'success',
            'message' => 'Book deleted'
        ]);
    }
}