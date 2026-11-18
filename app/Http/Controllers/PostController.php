<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Post;
use App\Models\Tag;
use Illuminate\Http\Request;

class PostController extends Controller
{
    // Список элементов с использованием связей, Query Scopes и SoftDeletes
    public function index(Request $request)
    {
        $filter = $request->query('filter', 'all');
        $query = Post::with(['category', 'tags', 'comments']);

        if ($filter === 'published') {
            $query->published();
        } elseif ($filter === 'popular') {
            $query->popular();
        } elseif ($filter === 'trashed') {
            $query->onlyTrashed();
        } else {
            $query->withTrashed();
        }

        return view('posts.index', [
            'posts' => $query->latest('id')->get(),
            'filter' => $filter,
        ]);
    }

    // Форма создания
    public function create()
    {
        return view('posts.create', [
            'categories' => Category::all(),
            'tags' => Tag::all(),
        ]);
    }

    // Сохранение новой записи
    public function store(Request $request)
    {
        $validated = $request->validate([
            'category_id' => 'required|exists:categories,id',
            'title' => 'required|min:3|max:255',
            'content' => 'required|min:5',
            'tags' => 'nullable|array',
        ]);

        $post = Post::create([
            'category_id' => $validated['category_id'],
            'user_id' => 1,
            'title' => $validated['title'],
            'content' => $validated['content'],
            'is_published' => $request->has('is_published'),
        ]);

        if (!empty($validated['tags'])) {
            $post->tags()->sync($validated['tags']);
        }

        return redirect()->route('posts.index')
            ->with('success', 'Статья создана!');
    }

    // Просмотр одного элемента со связями
    public function show(int $id)
    {
        $post = Post::withTrashed()
            ->with(['category', 'user', 'tags', 'comments'])
            ->findOrFail($id);

        $post->increment('views');

        return view('posts.show', ['post' => $post]);
    }

    // Форма редактирования
    public function edit(int $id)
    {
        return view('posts.edit', [
            'post' => Post::withTrashed()->findOrFail($id),
            'categories' => Category::all(),
            'tags' => Tag::all(),
        ]);
    }

    // Обновление записи
    public function update(Request $request, int $id)
    {
        $post = Post::withTrashed()->findOrFail($id);

        $validated = $request->validate([
            'category_id' => 'required|exists:categories,id',
            'title' => 'required|min:3|max:255',
            'content' => 'required|min:5',
            'tags' => 'nullable|array',
        ]);

        $post->update([
            'category_id' => $validated['category_id'],
            'title' => $validated['title'],
            'content' => $validated['content'],
            'is_published' => $request->has('is_published'),
        ]);

        $post->tags()->sync($validated['tags'] ?? []);

        return redirect()->route('posts.show', $post->id)
            ->with('success', 'Статья обновлена!');
    }

    // Мягкое удаление (Soft Delete)
    public function destroy(int $id)
    {
        $post = Post::findOrFail($id);
        $post->delete();

        return redirect()->route('posts.index')
            ->with('success', 'Статья перемещена в корзину (Soft Delete).');
    }

    // Восстановление мягко удаленной записи
    public function restore(int $id)
    {
        $post = Post::onlyTrashed()->findOrFail($id);
        $post->restore();

        return redirect()->route('posts.show', $post->id)
            ->with('success', 'Статья восстановлена!');
    }
}
