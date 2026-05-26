<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Borrowing;
use App\Models\Reader;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;

class BorrowingController extends Controller
{
    public function index(): JsonResponse
    {
        return response()->json(Borrowing::with(['book', 'reader'])->get());
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'book_id' => 'required|exists:books,id',
            'reader_id' => 'required|exists:readers,id',
            'borrowed_at' => 'required|date',
        ]);

        $borrowing = Borrowing::create($validated);

        return response()->json($borrowing->load(['book', 'reader']), Response::HTTP_CREATED);
    }

    public function show(Borrowing $borrowing): JsonResponse
    {
        return response()->json($borrowing->load(['book', 'reader']));
    }

    public function update(Request $request, Borrowing $borrowing): JsonResponse
    {
        $validated = $request->validate([
            'book_id' => 'sometimes|exists:books,id',
            'reader_id' => 'sometimes|exists:readers,id',
            'borrowed_at' => 'sometimes|date',
            'returned_at' => 'nullable|date',
        ]);

        $borrowing->update($validated);

        return response()->json($borrowing->load(['book', 'reader']));
    }

    public function destroy(Borrowing $borrowing): JsonResponse
    {
        $borrowing->delete();

        return response()->json(null, Response::HTTP_NO_CONTENT);
    }

    public function borrow(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'book_id' => 'required|exists:books,id',
            'reader_id' => 'required|exists:readers,id',
        ]);

        $borrowing = DB::transaction(function () use ($validated) {
            $book = Book::where('id', $validated['book_id'])
                ->lockForUpdate()
                ->firstOrFail();

            if ($book->available_copies < 1) {
                abort(Response::HTTP_CONFLICT, 'No available copies of this book.');
            }

            $book->decrement('available_copies');

            return Borrowing::create([
                'book_id' => $validated['book_id'],
                'reader_id' => $validated['reader_id'],
                'borrowed_at' => now(),
            ]);
        });

        return response()->json($borrowing->load(['book', 'reader']), Response::HTTP_CREATED);
    }

    public function returnBook(Request $request, Borrowing $borrowing): JsonResponse
    {
        $validated = $request->validate([
            'returned_at' => 'nullable|date',
        ]);

        DB::transaction(function () use ($borrowing, $validated) {
            $borrowing->update([
                'returned_at' => $validated['returned_at'] ?? now(),
            ]);

            $borrowing->book()->increment('available_copies');
        });

        return response()->json($borrowing->fresh()->load(['book', 'reader']));
    }
}
