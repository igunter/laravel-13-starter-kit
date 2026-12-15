<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class NavbarTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_sees_home_log_in_and_register_in_bar_and_offcanvas(): void
    {
        $html = $this->get(route('home'))->assertOk()->getContent();

        foreach (['>Home<', '>Log in<', '>Register<'] as $label) {
            $this->assertSame(2, substr_count($html, $label), "{$label} should appear in the bar and the offcanvas");
        }
        $this->assertStringNotContainsString('>Log out<', $html);
    }

    public function test_only_the_extra_links_are_collapsible(): void
    {
        $html = $this->get(route('home'))->assertOk()->getContent();

        preg_match('/data-nav-links>(.*?)<\/div>/s', $html, $collapsible);

        $this->assertStringContainsString('>Link 1<', $collapsible[1]);
        foreach (['>Home<', '>Log in<', '>Register<'] as $pinned) {
            $this->assertStringNotContainsString($pinned, $collapsible[1], "{$pinned} must stay in the bar");
        }
    }

    public function test_user_sees_home_account_and_log_out_in_bar_and_offcanvas(): void
    {
        $user = User::factory()->create(['name' => 'Jane Doe']);

        $html = $this->actingAs($user)->get(route('dashboard'))->assertOk()->getContent();

        foreach (['>Home<', '>Jane Doe<', '>Log out<'] as $label) {
            $this->assertSame(2, substr_count($html, $label), "{$label} should appear in the bar and the offcanvas");
        }
        $this->assertStringNotContainsString('>Log in<', $html);
    }
}
