<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LayoutTest extends TestCase
{
    use RefreshDatabase;

    public function test_layout_renders_landmarks_nav_and_donate(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('Skip to main content')
            ->assertSee('id="main"', false)
            ->assertSee('aria-label="Main"', false)
            ->assertSee('Events &amp; Stories', false)
            ->assertSee('Stay Updated')
            ->assertSee('name="website"', false)
            ->assertSee(url('/donate'));
    }

    public function test_todo_facts_are_hidden_from_visitors(): void
    {
        $this->get('/')->assertDontSee('[TODO', false);
    }

    public function test_ugx_and_fact_helpers(): void
    {
        $this->assertSame('UGX 1,500,000', ugx(1500000));
        $this->assertSame('UGX 0', ugx(null));
        $this->assertSame('+256 703 821440', fact('phone'));
        $this->assertNull(fact('address'));
        $this->assertSame('Wakiso, Uganda', fact('location'));
    }
}
