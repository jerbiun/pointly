<?php

use function Laravel\Folio\{name};

name('terms');
?>

<x-layouts.marketing>
    <x-container class="prose prose-slate max-w-3xl py-16">
        <h1>{{ __('pointly.legal.terms_title') }}</h1>
        <p>{{ __('pointly.legal.terms_intro') }}</p>
        <h2>{{ __('pointly.legal.usage') }}</h2>
        <p>{{ __('pointly.legal.usage_body') }}</p>
        <h2>{{ __('pointly.legal.subscriptions') }}</h2>
        <p>{{ __('pointly.legal.subscriptions_body') }}</p>
        <h2>{{ __('pointly.legal.liability') }}</h2>
        <p>{{ __('pointly.legal.liability_body') }}</p>
    </x-container>
</x-layouts.marketing>
