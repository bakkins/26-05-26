<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Book;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class BookController extends Controller
{
    public function index(): JsonResponse
    {
        return response()->json(Book::withCount('comments')->get());
    }

    public function search(Request $request): JsonResponse
    {
        $title = $request->query('title');

        if (!$title) {
            return response()->json([]);
        }

        $books = Book::where('title', 'like', '%' . $title . '%')->get();

        return response()->json($books);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'isbn' => 'required|string|max:20|unique:books,isbn',
            'available_copies' => 'required|integer|min:0',
        ]);

        $book = Book::create($validated);

        return response()->json($book, Response::HTTP_CREATED);
    }

    public function show(Book $book): JsonResponse
    {
        $book->loadCount('comments');

        return response()->json($book);
    }

    public function update(Request $request, Book $book): JsonResponse
    {
        $validated = $request->validate([
            'title' => 'sometimes|string|max:255',
            'isbn' => 'sometimes|string|max:20|unique:books,isbn,' . $book->id,
            'available_copies' => 'sometimes|integer|min:0',
        ]);

        $book->update($validated);

        return response()->json($book);
    }

    public function destroy(Book $book): JsonResponse
    {
        $book->delete();

        return response()->json(null, Response::HTTP_NO_CONTENT);
    }

    public function logs(): JsonResponse
    {
        return response()->json(\App\Models\BookLog::with('book')->latest('changed_at')->get());
    }
}
