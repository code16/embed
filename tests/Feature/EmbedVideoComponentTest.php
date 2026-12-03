<?php

namespace Code16\Embed\Tests\Feature;

use Code16\Embed\Tests\EmbedTestCase;
use Illuminate\Support\Facades\Blade;
use PHPUnit\Framework\Attributes\Test;

class EmbedVideoComponentTest extends EmbedTestCase
{
    protected function getEnvironmentSetUp($app)
    {
        $app['view']->addNamespace('embed', __DIR__.'/../../resources/views');
    }

    #[Test]
    public function it_renders_a_video_service_with_object_view_data()
    {
        $html = Blade::render('<x-embed-video url="https://www.youtube.com/watch?v=dQw4w9WgXcQ" class="foo" />');

        $this->assertStringContainsString('dQw4w9WgXcQ', $html);
        $this->assertStringContainsString('foo', $html);
    }

    #[Test]
    public function it_renders_the_fallback_service()
    {
        $html = Blade::render('<x-embed-video url="https://example.com/some-video" />');

        $this->assertStringContainsString('Unknown embed url', $html);
    }
}
