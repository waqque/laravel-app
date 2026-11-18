<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Post;
use App\Models\Tag;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $user = User::firstOrCreate(
            ['email' => 'student@example.com'],
            ['name' => 'Студент', 'password' => bcrypt('password')]
        );

        $catLaravel = Category::create(['name' => 'Laravel']);
        $catPhp = Category::create(['name' => 'PHP']);

        $tagOrm = Tag::create(['name' => 'Eloquent']);
        $tagApi = Tag::create(['name' => 'API']);
        $tagDb = Tag::create(['name' => 'База данных']);

        $post1 = Post::create([
            'category_id' => $catLaravel->id,
            'user_id' => $user->id,
            'title' => 'Знакомство с Eloquent ORM',
            'content' => 'Eloquent позволяет удобно работать с таблицами базы данных как с объектами PHP.',
            'is_published' => true,
            'views' => 120,
        ]);
        $post1->tags()->sync([$tagOrm->id, $tagDb->id]);

        $post2 = Post::create([
            'category_id' => $catPhp->id,
            'user_id' => $user->id,
            'title' => 'Создание API на Laravel',
            'content' => 'API Resource помогает возвращать модели в красивом формате JSON.',
            'is_published' => true,
            'views' => 30,
        ]);
        $post2->tags()->sync([$tagApi->id]);

        // Черновик (не опубликован)
        Post::create([
            'category_id' => $catLaravel->id,
            'user_id' => $user->id,
            'title' => 'Черновик статьи',
            'content' => 'Эта статья еще не опубликована.',
            'is_published' => false,
            'views' => 0,
        ]);

        // Мягко удаленный пост
        $deletedPost = Post::create([
            'category_id' => $catPhp->id,
            'user_id' => $user->id,
            'title' => 'Удаленная статья',
            'content' => 'Этот пост был удален через SoftDeletes.',
            'is_published' => true,
            'views' => 10,
        ]);
        $deletedPost->delete();

        // Полиморфные комментарии
        $post1->comments()->create([
            'author_name' => 'Алексей',
            'body' => 'Очень понятный пример!',
        ]);

        $catLaravel->comments()->create([
            'author_name' => 'Преподаватель',
            'body' => 'Хорошая категория для изучения фреймворка.',
        ]);
    }
}
