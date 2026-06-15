<?php

use function Laravel\Folio\{middleware, name};

middleware(['auth', \App\Http\Middleware\EnsureHouseholdMember::class]);
name('settings.shortcuts');
?>

<x-layouts.app>
    <x-app.container class="py-6">
        <livewire:pointly.shortcuts />
    </x-app.container>
</x-layouts.app>
