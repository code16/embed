<?php

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

beforeEach(function () {
    Http::fake([
        'vimeo.com/api/oembed.json*' => Http::response([
            'html' => '<iframe src="https://player.vimeo.com/video/295522327?h=7c6d5c70c8&amp;app_id=122963" width="640" height="360"></iframe>',
            'thumbnail_url' => 'https://i.vimeocdn.com/video/thumb.jpg',
        ]),
    ]);
});

it('renders an iframe with the expected src', function (string $url, string $expectedSrc, string $expectedAutoplaySrc) {
    $this->blade('<x-embed-video :url="$url" />', ['url' => $url])
        ->assertSee($expectedSrc)
        ->assertDontSee('&amp;amp;', false);

    $this->blade('<x-embed-video :url="$url" :autoplay="$autoplay" />', ['url' => $url, 'autoplay' => true])
        ->assertSee($expectedAutoplaySrc)
        ->assertDontSee('&amp;amp;', false);
})->with([
    'youtube' => [
        'https://youtu.be/MsiSPo2s3H4',
        'https://www.youtube-nocookie.com/embed/MsiSPo2s3H4?autoplay=0',
        'https://www.youtube-nocookie.com/embed/MsiSPo2s3H4?autoplay=1',
    ],
    'dailymotion' => [
        'https://www.dailymotion.com/video/12345',
        'https://www.dailymotion.com/embed/video/12345?autoplay=0',
        'https://www.dailymotion.com/embed/video/12345?autoplay=1',
    ],
    'vimeo' => [
        'https://vimeo.com/295522327',
        'https://player.vimeo.com/video/295522327?h=7c6d5c70c8&app_id=122963&autoplay=0',
        'https://player.vimeo.com/video/295522327?h=7c6d5c70c8&app_id=122963&autoplay=1',
    ],
]);

it('renders the fallback for an unknown url', function () {
    Log::shouldReceive('error')
        ->once()
        ->with('Unknown embed url : https://example.com/unknown-video');

    $this->blade('<x-embed-video :url="$url" />', ['url' => 'https://example.com/unknown-video'])
        ->assertSee('Unknown embed url : https://example.com/unknown-video', false);
});
