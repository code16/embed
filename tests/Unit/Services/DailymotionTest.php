<?php

use Code16\Embed\Services\Dailymotion;
use Code16\Embed\ValueObjects\Url;

beforeEach(function () {
    $this->service = new Dailymotion(new Url('https://www.dailymotion.com/video/12345'));
});

it('renders the correct view', function () {
    expect($this->service->fullViewName())->toBe('embed::services.dailymotion');
});

it('detects appropriate urls', function () {
    $validUrls = [
        'https://www.dailymotion.com/video/12345',
        'https://www.dailymotion.com/video/12345?playlist=67890',
        'https://dai.ly/12345',
    ];

    foreach ($validUrls as $url) {
        expect($this->service->detect(new Url($url)))->toBeTrue("Service didn't correctly detect: $url");
    }
});

it('has expected view data', function () {
    $viewData = $this->service->viewData();

    expect($viewData)->toHaveKey('service')
        ->and($viewData['service'])->toBeInstanceOf(Dailymotion::class)
        ->and($viewData['service']->videoId())->toBe('12345');
});

it('generates the expected embed url', function () {
    expect($this->service->embedUrl())->toBe('https://www.dailymotion.com/embed/video/12345?autoplay=0')
        ->and($this->service->embedUrl(true))->toBe('https://www.dailymotion.com/embed/video/12345?autoplay=1');
});
