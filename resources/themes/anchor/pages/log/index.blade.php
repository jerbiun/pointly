<?php

use function Laravel\Folio\{middleware, name};

middleware(['auth', \App\Http\Middleware\EnsureHouseholdMember::class]);
name('log');
?>

<x-layouts.app>
    <x-app.container class="py-6">
        <livewire:pointly.task-log />
    </x-app.container>
</x-layouts.app>
