<?php

use function Laravel\Folio\{name};

name('invite');
?>

<x-layouts.marketing>
    <x-container class="py-16">
        <livewire:pointly.invite-accept :token="request()->query('token')" />
    </x-container>
</x-layouts.marketing>
