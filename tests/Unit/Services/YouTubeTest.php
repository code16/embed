<?php

use Code16\Embed\Services\YouTube;
use Code16\Embed\ValueObjects\Url;

beforeEach(function () {
    $this->service = new YouTube(new Url('https://youtu.be/MsiSPo2s3H4'));
});

it('renders the correct view', function () {
    expect($this->service->fullViewName())->toBe('embed::services.youtube');
});

it('detects appropriate urls', function () {
    $validUrls = [
        'https://youtu.be/MsiSPo2s3H4',
        'https://www.youtube.com/embed/MsiSPo2s3H4',
        'https://www.youtube.com/watch?v=MsiSPo2s3H4',
        'https://www.youtube.com/?v=MsiSPo2s3H4',
        'https://www.youtube.com/v/MsiSPo2s3H4',
        'https://www.youtube.com/e/MsiSPo2s3H4',
        'https://www.youtube.com/user/username#p/u/11/MsiSPo2s3H4',
        'https://www.youtube.com/sandalsResorts#p/c/54B8C800269D7C1B/0/MsiSPo2s3H4',
        'https://www.youtube.com/watch?feature=player_embedded&v=MsiSPo2s3H4',
        'https://www.youtube.com/?feature=player_embedded&v=MsiSPo2s3H4',
    ];

    foreach ($validUrls as $url) {
        expect($this->service->detect(new Url($url)))->toBeTrue("Service didn't correctly detect: $url");
    }
});

it('has expected view data', function () {
    $viewData = $this->service->viewData();

    expect($viewData)->toHaveKey('service')
        ->and($viewData['service'])->toBeInstanceOf(YouTube::class)
        ->and($viewData['service']->videoId())->toBe('MsiSPo2s3H4');
});

it('generates the expected embed url', function () {
    expect($this->service->embedUrl())->toBe('https://www.youtube-nocookie.com/embed/MsiSPo2s3H4?autoplay=0')
        ->and($this->service->embedUrl(true))->toBe('https://www.youtube-nocookie.com/embed/MsiSPo2s3H4?autoplay=1');
});
