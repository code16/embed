<?php

use Code16\Embed\ServiceFactory;
use Code16\Embed\Services\Fallback;
use Code16\Embed\Tests\Fakes\Services\FakeServiceOne;
use Code16\Embed\Tests\Fakes\Services\FakeServiceTwo;
use Code16\Embed\ValueObjects\Url;

it('can get a service by url', function () {
    ServiceFactory::fake();

    expect(ServiceFactory::getByUrl(new Url('https://one.com')))->toBeInstanceOf(FakeServiceOne::class)
        ->and(ServiceFactory::getByUrl(new Url('https://two.com')))->toBeInstanceOf(FakeServiceTwo::class);
});

it('returns null if no service exists to handle the url', function () {
    ServiceFactory::fake();

    expect(ServiceFactory::getByUrl(new Url('https://non-existing-service.com')))->toBeNull();
});

it('can get a fallback service', function () {
    expect(ServiceFactory::getFallback(new Url('https://non-existing-service.com')))
        ->toBeInstanceOf(Fallback::class);
});
