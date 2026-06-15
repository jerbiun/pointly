<?php

use function Laravel\Folio\{middleware, name};

middleware(['auth', \App\Http\Middleware\EnsureHouseholdMember::class]);
name('family-settings');
?>

<x-layouts.app>
    <x-app.container class="py-6">
        <livewire:pointly.family-settings />
    </x-app.container>
</x-layouts.app>
