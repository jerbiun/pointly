<?php

use function Laravel\Folio\{middleware, name};

middleware(['auth', \App\Http\Middleware\EnsureHouseholdMember::class]);
name('insights');
?>

<x-layouts.app>
    <x-app.container class="py-6">
        <livewire:pointly.insights />
    </x-app.container>
</x-layouts.app>
