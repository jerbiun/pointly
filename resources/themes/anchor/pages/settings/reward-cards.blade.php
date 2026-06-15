<?php

use function Laravel\Folio\{middleware, name};

middleware(['auth', \App\Http\Middleware\EnsureHouseholdMember::class]);
name('settings.reward-cards');
?>

<x-layouts.app>
    <x-app.container class="py-6">
        <livewire:pointly.reward-cards />
    </x-app.container>
</x-layouts.app>
