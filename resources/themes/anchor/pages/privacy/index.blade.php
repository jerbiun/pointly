<?php

use function Laravel\Folio\{name};

name('privacy');
?>

<x-layouts.marketing>
    <x-container class="prose prose-slate max-w-3xl py-16">
        <h1>{{ __('pointly.legal.privacy_title') }}</h1>
        <p>{{ __('pointly.legal.privacy_intro') }}</p>
        <h2>{{ __('pointly.legal.data_collected') }}</h2>
        <p>{{ __('pointly.legal.data_collected_body') }}</p>
        <h2>{{ __('pointly.legal.children') }}</h2>
        <p>{{ __('pointly.legal.children_body') }}</p>
        <h2>{{ __('pointly.legal.deletion') }}</h2>
        <p>{{ __('pointly.legal.deletion_body') }}</p>
        <h2>{{ __('pointly.legal.contact') }}</h2>
        <p>{{ __('pointly.legal.contact_body') }}</p>
    </x-container>
</x-layouts.marketing>
