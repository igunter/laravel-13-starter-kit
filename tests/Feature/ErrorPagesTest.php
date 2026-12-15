<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\Route;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class ErrorPagesTest extends TestCase
{
    /**
     * @return array<string, array{int, string}>
     */
    public static function errorPages(): array
    {
        return [
            '403' => [403, 'Forbidden'],
            '404' => [404, 'Page not found'],
            '419' => [419, 'Page expired'],
            '429' => [429, 'Too many requests'],
            '500' => [500, 'Server error'],
            '503' => [503, 'Service unavailable'],
        ];
    }

    #[DataProvider('errorPages')]
    public function test_styled_error_page_is_rendered(int $status, string $title): void
    {
        Route::get("/_error/{$status}", fn () => abort($status));

        $this->get("/_error/{$status}")
            ->assertStatus($status)
            ->assertSee($title)
            ->assertSee('Go home');
    }

    public function test_unknown_url_renders_the_404_page(): void
    {
        $this->get('/does-not-exist')->assertNotFound()->assertSee('Page not found');
    }
}
