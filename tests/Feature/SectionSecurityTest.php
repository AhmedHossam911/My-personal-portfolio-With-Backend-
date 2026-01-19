<?php

namespace Tests\Feature;

use App\Models\Section;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SectionSecurityTest extends TestCase
{
    use RefreshDatabase;

    private $user;

    protected function setUp(): void
    {
        parent::setUp();
        // Create an admin user if authentication is required (assuming it is based on routes)
        $this->user = User::factory()->create();
    }

    public function test_it_allows_safe_html()
    {
        $safeHtml = '<div><h1>Title</h1><p>Paragraph</p></div>';

        $response = $this->actingAs($this->user)->post(route('dashboard.sections.store'), [
            'title' => 'Safe Section',
            'type' => 'html',
            'content' => $safeHtml,
            'is_visible' => '1',
            'order' => 1,
        ]);

        $response->assertRedirect(route('dashboard.sections.index'));

        $this->assertDatabaseHas('sections', [
            'title' => 'Safe Section',
            // Note: DOMDocument might normalize HTML (e.g. adding newlines or wrapper), so we check containment if exact match fails
            // But let's check exact first, knowing our implementation returns innerHTML of a wrapper div.
            // It might decode entities too.
        ]);

        $section = Section::where('title', 'Safe Section')->first();
        // We assert that the tags are preserved
        $this->assertStringContainsString('<h1>Title</h1>', $section->content);
        $this->assertStringContainsString('<p>Paragraph</p>', $section->content);
    }

    public function test_it_strips_script_tags()
    {
        $maliciousHtml = '<div><script>alert("xss")</script><p>Safe</p></div>';

        $this->actingAs($this->user)->post(route('dashboard.sections.store'), [
            'title' => 'Script Section',
            'type' => 'html',
            'content' => $maliciousHtml,
            'is_visible' => '1',
            'order' => 2,
        ]);

        $section = Section::where('title', 'Script Section')->first();

        $this->assertStringNotContainsString('<script>', $section->content);
        $this->assertStringNotContainsString('alert("xss")', $section->content);
        $this->assertStringContainsString('<p>Safe</p>', $section->content);
    }

    public function test_it_removes_onclick_attributes()
    {
        $maliciousHtml = '<button onclick="alert(\'xss\')">Click Me</button>';

        $this->actingAs($this->user)->post(route('dashboard.sections.store'), [
            'title' => 'Event Section',
            'type' => 'html',
            'content' => $maliciousHtml,
            'is_visible' => '1',
            'order' => 3,
        ]);

        $section = Section::where('title', 'Event Section')->first();

        $this->assertStringNotContainsString('onclick', $section->content);
        // The button tag should remain
        $this->assertStringContainsString('<button>', $section->content);
        $this->assertStringContainsString('Click Me', $section->content);
    }

    public function test_it_removes_javascript_links()
    {
        $maliciousHtml = '<a href="javascript:alert(1)">Link</a>';

        $this->actingAs($this->user)->post(route('dashboard.sections.store'), [
            'title' => 'JS Link Section',
            'type' => 'html',
            'content' => $maliciousHtml,
            'is_visible' => '1',
            'order' => 4,
        ]);

        $section = Section::where('title', 'JS Link Section')->first();

        $this->assertStringNotContainsString('javascript:alert(1)', $section->content);
        // Depending on implementation, it might remove the attribute entirely or clear it.
        // Our implementation removes the attribute.
        $this->assertStringNotContainsString('href', $section->content);
        $this->assertStringContainsString('<a>', $section->content);
    }

    public function test_it_removes_iframe_tags()
    {
        $maliciousHtml = '<iframe src="http://evil.com"></iframe><p>After</p>';

        $this->actingAs($this->user)->post(route('dashboard.sections.store'), [
            'title' => 'Iframe Section',
            'type' => 'html',
            'content' => $maliciousHtml,
            'is_visible' => '1',
            'order' => 5,
        ]);

        $section = Section::where('title', 'Iframe Section')->first();

        $this->assertStringNotContainsString('<iframe', $section->content);
        $this->assertStringContainsString('<p>After</p>', $section->content);
    }
}
