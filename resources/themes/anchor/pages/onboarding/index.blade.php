<?php

use function Laravel\Folio\{middleware, name};

middleware(['auth', \App\Http\Middleware\RedirectIfOnboarded::class]);
name('onboarding');
?>

<x-layouts.app>
    <x-app.container class="py-8">
        <livewire:pointly.onboarding />
    </x-app.container>
</x-layouts.app>
