<?php

use Code16\Embed\Services\Fallback;
use Code16\Embed\ValueObjects\Url;

it('returns the original url as embed url', function () {
    $fallback = new Fallback(new Url('https://example.com/some-video'));

    expect($fallback->embedUrl())->toBe('https://example.com/some-video')
        ->and($fallback->embedUrl(true))->toBe('https://example.com/some-video');
});
