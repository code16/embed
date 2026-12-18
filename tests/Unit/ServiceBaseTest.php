<?php

use Code16\Embed\Tests\Fakes\Services\FakeServiceOne;
use Code16\Embed\Tests\Fakes\Services\FakeServiceTwo;
use Code16\Embed\ValueObjects\Url;

it('can guess view name', function () {
    expect((new FakeServiceOne(new Url('https://one.com')))->fullViewName())
        ->toBe('embed::services.fake-service-one')
        ->and((new FakeServiceTwo(new Url('https://two.com')))->fullViewName())
        ->toBe('embed::services.fake-service-two');
});

it('can pass view data', function () {
    expect((new FakeServiceOne(new Url('https://one.com')))->viewData()['foo'])
        ->toBe('bar');
});
