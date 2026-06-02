<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Reader;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class ReaderController extends Controller
{
    public function index(): JsonResponse
    {
        return response()->json(Reader::withCount('comments')->get());
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:readers,email',
        ]);

        $reader = Reader::create($validated);

        return response()->json($reader, Response::HTTP_CREATED);
    }

    public function show(Reader $reader): JsonResponse
    {
        $reader->loadCount('comments');

        return response()->json($reader);
    }

    public function update(Request $request, Reader $reader): JsonResponse
    {
        $validated = $request->validate([
            'name' => 'sometimes|string|max:255',
            'email' => 'sometimes|email|max:255|unique:readers,email,' . $reader->id,
        ]);

        $reader->update($validated);

        return response()->json($reader);
    }

    public function destroy(Reader $reader): JsonResponse
    {
        $reader->delete();

        return response()->json(null, Response::HTTP_NO_CONTENT);
    }
}
