@php
/**
 * @var \Code16\Embed\View\Components\EmbedVideo $self
 */
@endphp

@include($self->serviceViewName(), [
    ...$self->serviceViewData(),
    'attributes' => $attributes,
    'autoplay' => $autoplay,
])
