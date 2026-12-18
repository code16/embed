<?php

use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\View;

beforeEach(function () {
    View::replaceNamespace('embed', __DIR__.'/../../resources/views');
});

it('renders a video service with object view data', function () {
    $html = Blade::render('<x-embed-video url="https://www.youtube.com/watch?v=dQw4w9WgXcQ" class="foo" />');

    expect($html)
        ->toContain('dQw4w9WgXcQ')
        ->toContain('foo');
});

it('renders the fallback service', function () {
    $html = Blade::render('<x-embed-video url="https://example.com/some-video" />');

    expect($html)->toContain('Unknown embed url');
});
