<?php

namespace Tests\Feature;

use Database\Seeders\LegalDocumentSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LegalPagesTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(LegalDocumentSeeder::class);
    }

    public function test_privacy_policy_page_renders(): void
    {
        $this->get(route('legal.privacy'))->assertOk()->assertSee('Privacy Policy');
    }

    public function test_terms_and_conditions_page_renders(): void
    {
        $this->get(route('legal.terms'))->assertOk()->assertSee('Terms & Conditions');
    }

    public function test_about_hydrogen_page_renders(): void
    {
        $this->get(route('pages.about'))->assertOk()->assertSee('About Hydrogen');
    }
}
