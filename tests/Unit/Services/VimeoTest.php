<?php

use Code16\Embed\Services\Vimeo;
use Code16\Embed\ValueObjects\Url;
use Illuminate\Support\Facades\Http;

beforeEach(function () {
    Http::fake([
        'vimeo.com/api/oembed.json*' => Http::response([
            'html' => '<iframe src="https://player.vimeo.com/video/295522327?h=7c6d5c70c8&amp;app_id=122963" width="640" height="360"></iframe>',
            'thumbnail_url' => 'https://i.vimeocdn.com/video/thumb.jpg',
        ]),
    ]);

    $this->service = new Vimeo(new Url('https://vimeo.com/295522327'));
});

it('renders the correct view', function () {
    expect($this->service->fullViewName())->toBe('embed::services.vimeo');
});

it('detects appropriate urls', function () {
    $validUrls = [
        'https://vimeo.com/295522327',
    ];

    foreach ($validUrls as $url) {
        expect($this->service->detect(new Url($url)))->toBeTrue("Service didn't correctly detect: $url");
    }
});

it('has expected view data', function () {
    $viewData = $this->service->viewData();

    expect($viewData)->toHaveKey('service')
        ->and($viewData['service'])->toBeInstanceOf(Vimeo::class)
        ->and($viewData['service']->videoId())->toBe('295522327');
});

it('generates the expected embed url', function () {
    expect($this->service->embedUrl())->toBe('https://player.vimeo.com/video/295522327?h=7c6d5c70c8&app_id=122963&autoplay=0')
        ->and($this->service->embedUrl(true))->toBe('https://player.vimeo.com/video/295522327?h=7c6d5c70c8&app_id=122963&autoplay=1');
});
