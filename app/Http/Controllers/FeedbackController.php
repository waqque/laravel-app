<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;

class FeedbackController extends Controller
{
    // Показать форму
    public function create()
    {
        return view('pages.form');
    }

    // Проверить данные и сохранить в JSON-файл с уникальным именем
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|min:2|max:100',
            'email' => 'required|email',
            'message' => 'required|min:5|max:1000',
        ], [
            'name.required' => 'Введите имя.',
            'name.min' => 'Имя должно быть не короче 2 символов.',
            'email.required' => 'Введите email.',
            'email.email' => 'Введите корректный email.',
            'message.required' => 'Введите сообщение.',
            'message.min' => 'Сообщение должно быть не короче 5 символов.',
        ]);

        $dir = storage_path('app/submissions');
        if (!File::isDirectory($dir)) {
            File::makeDirectory($dir, 0755, true);
        }

        // Уникальное имя файла
        $filename = 'data_' . date('Ymd_His') . '_' . uniqid() . '.json';

        $data = [
            'name' => $validated['name'],
            'email' => $validated['email'],
            'message' => $validated['message'],
            'created_at' => date('Y-m-d H:i:s'),
        ];

        File::put(
            $dir . DIRECTORY_SEPARATOR . $filename,
            json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE)
        );

        return redirect()->route('feedback.create')
            ->with('success', 'Данные успешно сохранены в файл: ' . $filename);
    }

    // Показать таблицу всех полученных данных
    public function index()
    {
        $dir = storage_path('app/submissions');
        $files = File::isDirectory($dir) ? (File::glob($dir . '/*.json') ?: []) : [];

        $submissions = [];
        foreach ($files as $file) {
            $item = json_decode(File::get($file), true);
            if (is_array($item)) {
                $item['filename'] = basename($file);
                $submissions[] = $item;
            }
        }

        return view('pages.table', [
            'submissions' => $submissions,
        ]);
    }
}
