<?php

namespace Tests\Feature;

use Tests\TestCase;

class LocalePrefixTest extends TestCase
{
    public function test_default_language_has_no_prefix_and_is_ltr(): void
    {
        $this->get('/components/button')
            ->assertOk()
            ->assertSee('<html lang="en" dir="ltr">', false);
    }

    public function test_arabic_prefix_serves_the_same_page_right_to_left(): void
    {
        $this->get('/ar/components/button')
            ->assertOk()
            ->assertSee('<html lang="ar" dir="rtl">', false)
            // Links generated on the page stay in the current language...
            ->assertSee('/ar/components/accordion"', false)
            // ...while built assets still load from the root.
            ->assertDontSee('/ar/build/', false);
    }

    public function test_arabic_home_resolves(): void
    {
        $this->get('/ar')->assertOk();
    }

    public function test_arabic_markdown_route_resolves(): void
    {
        $this->get('/ar/components/button.md')->assertOk();
    }

    public function test_unknown_prefix_is_not_treated_as_a_language(): void
    {
        $this->get('/xx/components/button')->assertNotFound();
    }
}
