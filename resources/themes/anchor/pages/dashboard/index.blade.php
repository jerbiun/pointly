<?php

use function Laravel\Folio\{middleware, name};

middleware(['auth', \App\Http\Middleware\EnsureHouseholdMember::class]);
name('dashboard');
?>

<x-layouts.app>
    <x-app.container x-data class="lg:space-y-6" x-cloak>
        <livewire:pointly.dashboard />
    </x-app.container>
</x-layouts.app>
