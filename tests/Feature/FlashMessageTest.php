<?php

namespace Tests\Feature;

use Tests\TestCase;

class FlashMessageTest extends TestCase
{
    public function test_flash_messages_are_rendered_and_escaped(): void
    {
        $this->withSession(['success' => 'Saved!', 'error' => '<b>Nope</b>'])
            ->get(route('home'))
            ->assertOk()
            ->assertSee('Saved!')
            ->assertSee('&lt;b&gt;Nope&lt;/b&gt;', false);
    }

    public function test_no_flash_markup_without_messages(): void
    {
        $this->get(route('home'))->assertOk()->assertDontSee('data-flash-dismiss', false);
    }

    public function test_layout_renders_footer_after_main_content(): void
    {
        $this->get(route('home'))->assertOk()->assertSeeInOrder(['</main>', '<footer', 'All rights reserved'], false);
    }

    public function test_header_sits_outside_the_scrolling_content_area(): void
    {
        $this->get(route('home'))->assertOk()
            ->assertSeeInOrder(['</header>', 'overflow-y-auto', '<main', '</main>', '<footer'], false);
    }

    public function test_navbar_renders_offcanvas_menu(): void
    {
        $this->get(route('home'))->assertOk()->assertSee('id="offcanvas"', false);
    }
}
