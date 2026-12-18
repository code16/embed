<?php

use Code16\Embed\ValueObjects\Url;

it('accepts a valid url', function () {
    expect(new Url('https://example.org'))->toBeInstanceOf(Url::class)
        ->and(new Url('http://example.org'))->toBeInstanceOf(Url::class);
});

it('throws an exception for an invalid url', function () {
    new Url('not-a-val..id-url');
})->throws(InvalidArgumentException::class);

it('can be cast to a string', function () {
    expect((string) new Url('https://example.org'))->toBe('https://example.org');
});

it('attempts to prepend https if missing', function () {
    $url = new Url('example.org');

    expect($url)->toBeInstanceOf(Url::class)
        ->and((string) $url)->toBe('https://example.org');
});
