<?php

use function Laravel\Folio\{name};

name('kid');
?>

<x-layouts.empty :dir="app()->getLocale() === 'ar' ? 'rtl' : 'ltr'">
    <div class="min-h-screen bg-[#fbfaf6] py-8" dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}">
        <livewire:pointly.kid-view :token="request()->query('id')" />
    </div>
</x-layouts.empty>
