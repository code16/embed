<?php

use Code16\Embed\Rules\EmbeddableUrl;
use Code16\Embed\Services\Dailymotion;
use Code16\Embed\Services\Vimeo;
use Code16\Embed\Services\YouTube;
use Illuminate\Support\Facades\Validator;

function validationMessagesFor(EmbeddableUrl $rule, string $url): array
{
    $messages = [];

    $rule->validate('attr', $url, function ($message) use (&$messages) {
        $messages[] = $message;
    });

    return $messages;
}

function expectValidationMessage(string $url, EmbeddableUrl $rule, string $expectedMessage): void
{
    $validator = Validator::make(
        ['url' => $url],
        ['url' => $rule],
    );

    expect($validator->messages()->get('url')[0])->toBe($expectedMessage);
}

it('passes a valid url for any service', function () {
    $validUrls = [
        'https://www.dailymotion.com/video/xg4y8d',
        'https://dai.ly/xg4y8d',
        'https://vimeo.com/148751763',
        'https://youtu.be/dQw4w9WgXcQ',
        'https://www.youtube.com/embed/dQw4w9WgXcQ',
    ];

    $messages = collect($validUrls)
        ->flatMap(fn ($url) => validationMessagesFor(new EmbeddableUrl(), $url))
        ->all();

    expect($messages)->toBeEmpty();
});

it('passes for an allowed service', function () {
    $rule = (new EmbeddableUrl())->allowedServices([YouTube::class]);

    expect(validationMessagesFor($rule, 'https://www.youtube.com/embed/dQw4w9WgXcQ'))->toBeEmpty();
});

it('passes for multiple allowed services', function () {
    $validUrls = [
        'https://www.youtube.com/embed/dQw4w9WgXcQ',
        'https://vimeo.com/148751763',
    ];

    $messages = collect($validUrls)
        ->flatMap(fn ($url) => validationMessagesFor(
            (new EmbeddableUrl())->allowedServices([YouTube::class, Vimeo::class]),
            $url
        ))
        ->all();

    expect($messages)->toBeEmpty();
});

it('fails for an invalid url', function () {
    expect(validationMessagesFor(new EmbeddableUrl(), 'some invalid url'))->not->toBeEmpty();
});

it('fails for an unsupported service', function () {
    $rule = (new EmbeddableUrl())->allowedServices([YouTube::class, Vimeo::class]);

    expect(validationMessagesFor($rule, 'https://www.real.com/video/xg4y8d'))->not->toBeEmpty();
});

it('replaces supported services in message with no services specified', function () {
    expectValidationMessage(
        'https://www.real.com/video/xg4y8d',
        new EmbeddableUrl(),
        'The url must be a URL from one of the following services: Dailymotion, Vimeo or YouTube.'
    );
});

it('replaces supported service in message', function () {
    expectValidationMessage(
        'https://www.real.com/video/xg4y8d',
        (new EmbeddableUrl())->allowedServices([YouTube::class]),
        'The url must be a URL from one of the following services: YouTube.'
    );
});

it('replaces supported services list in message', function () {
    expectValidationMessage(
        'https://www.real.com/video/xg4y8d',
        (new EmbeddableUrl())->allowedServices([YouTube::class, Vimeo::class, Dailymotion::class]),
        'The url must be a URL from one of the following services: Dailymotion, Vimeo or YouTube.'
    );
});
