<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\File;
use Tests\TestCase;

class FeedbackTest extends TestCase
{
    protected function tearDown(): void
    {
        $dir = storage_path('app/submissions');
        if (File::isDirectory($dir)) {
            File::cleanDirectory($dir);
        }
        parent::tearDown();
    }

    public function test_home_page_works(): void
    {
        $response = $this->get('/');
        $response->assertStatus(200);
        $response->assertSee('Добро пожаловать!');
    }

    public function test_form_validation_fails_when_empty(): void
    {
        $response = $this->post('/feedback', []);
        $response->assertSessionHasErrors(['name', 'email', 'message']);
    }

    public function test_form_saves_json_and_shows_in_table(): void
    {
        $response = $this->post('/feedback', [
            'name' => 'Иван',
            'email' => 'ivan@example.com',
            'message' => 'Тестовое сообщение',
        ]);

        $response->assertRedirect('/feedback');
        $response->assertSessionHas('success');

        $tableResponse = $this->get('/submissions');
        $tableResponse->assertStatus(200);
        $tableResponse->assertSee('Иван');
        $tableResponse->assertSee('ivan@example.com');
        $tableResponse->assertSee('Тестовое сообщение');
    }
}
