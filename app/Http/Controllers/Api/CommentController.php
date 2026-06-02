<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Comment;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class CommentController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $query = Comment::with(['user', 'commentable']);

        if ($request->filled('commentable_type') && $request->filled('commentable_id')) {
            $query->where('commentable_type', $request->commentable_type)
                  ->where('commentable_id', $request->commentable_id);
        }

        return response()->json($query->latest()->get());
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'commentable_type' => 'required|string',
            'commentable_id' => 'required|integer',
            'content' => 'required|string|max:10000',
        ]);

        $validated['user_id'] = $request->user()->id;

        $comment = Comment::create($validated);
        $comment->load(['user', 'commentable']);

        return response()->json($comment, Response::HTTP_CREATED);
    }

    public function show(Comment $comment): JsonResponse
    {
        $comment->load(['user', 'commentable']);

        return response()->json($comment);
    }

    public function update(Request $request, Comment $comment): JsonResponse
    {
        if ($comment->user_id !== $request->user()->id) {
            return response()->json(['message' => 'Forbidden'], Response::HTTP_FORBIDDEN);
        }

        $validated = $request->validate([
            'content' => 'required|string|max:10000',
        ]);

        $comment->update($validated);

        return response()->json($comment);
    }

    public function destroy(Request $request, Comment $comment): JsonResponse
    {
        if ($comment->user_id !== $request->user()->id) {
            return response()->json(['message' => 'Forbidden'], Response::HTTP_FORBIDDEN);
        }

        $comment->delete();

        return response()->json(null, Response::HTTP_NO_CONTENT);
    }
}
