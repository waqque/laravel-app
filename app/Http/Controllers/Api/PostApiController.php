<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\PostResource;
use App\Models\Post;
use Illuminate\Http\Request;

class PostApiController extends Controller
{
    // Список постов в формате JSON (API Resource)
    public function index(Request $request)
    {
        $query = Post::with(['category', 'tags', 'comments']);

        if ($request->query('filter') === 'published') {
            $query->published();
        } elseif ($request->query('filter') === 'popular') {
            $query->popular();
        } elseif ($request->query('filter') === 'trashed') {
            $query->onlyTrashed();
        }

        return PostResource::collection($query->latest('id')->get());
    }

    // Один пост в формате JSON
    public function show(int $id)
    {
        $post = Post::withTrashed()
            ->with(['category', 'tags', 'comments'])
            ->findOrFail($id);

        return new PostResource($post);
    }

    // Создание поста через API
    public function store(Request $request)
    {
        $validated = $request->validate([
            'category_id' => 'required|exists:categories,id',
            'title' => 'required|min:3|max:255',
            'content' => 'required|min:5',
            'is_published' => 'nullable|boolean',
            'tags' => 'nullable|array',
        ]);

        $post = Post::create([
            'category_id' => $validated['category_id'],
            'title' => $validated['title'],
            'content' => $validated['content'],
            'is_published' => $validated['is_published'] ?? true,
        ]);

        if (!empty($validated['tags'])) {
            $post->tags()->sync($validated['tags']);
        }

        $post->load(['category', 'tags', 'comments']);

        return (new PostResource($post))
            ->response()
            ->setStatusCode(201);
    }

    // Обновление поста через API
    public function update(Request $request, int $id)
    {
        $post = Post::findOrFail($id);

        $validated = $request->validate([
            'category_id' => 'sometimes|exists:categories,id',
            'title' => 'sometimes|min:3|max:255',
            'content' => 'sometimes|min:5',
            'is_published' => 'nullable|boolean',
            'tags' => 'nullable|array',
        ]);

        $post->update($validated);

        if (isset($validated['tags'])) {
            $post->tags()->sync($validated['tags']);
        }

        $post->load(['category', 'tags', 'comments']);

        return new PostResource($post);
    }

    // Мягкое удаление через API
    public function destroy(int $id)
    {
        $post = Post::findOrFail($id);
        $post->delete();

        return response()->json([
            'message' => 'Пост мягко удален',
            'id' => $id,
        ]);
    }

    // Восстановление через API
    public function restore(int $id)
    {
        $post = Post::onlyTrashed()->findOrFail($id);
        $post->restore();

        return response()->json([
            'message' => 'Пост восстановлен',
            'id' => $id,
        ]);
    }
}
