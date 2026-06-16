<header x-data="{ mobileMenuOpen: false }" class="absolute z-30 w-full">
    <x-container>
        <div class="flex relative z-30 justify-between items-center h-24 md:space-x-8">
            <div class="inline-flex">
            <!-- data-replace='{ "translate-y-12": "translate-y-0", "scale-110": "scale-100", "opacity-0": "opacity-100" }' -->
                <a href="{{ route('home') }}" wire:navigate class="flex justify-center items-center space-x-3 text-blue-500 brightness-0 transition-all duration-300 ease-out transform hover:brightness-100 grayscale-100">
                   <x-logo class="w-auto h-7"></x-logo>
                </a>
            </div>
            <div class="flex flex-grow justify-end -my-2 -mr-2 md:hidden">
                <div x-data="{ open: false }" class="relative mr-2">
                    <span class="bg-red-500 text-white text-[8px]">DEBUG</span>
                    <button x-on:click="open = !open" class="flex items-center text-zinc-700 dark:text-zinc-200 hover:text-zinc-900 px-3 py-2 bg-gray-100 rounded-full text-xs font-bold">
                        {{ strtoupper(app()->getLocale()) }}
                    </button>
                    <div x-show="open" @click.away="open = false" class="absolute right-0 mt-2 w-24 bg-white shadow-lg rounded-md p-1 z-50 text-xs" style="display: none;">
                        <a href="{{ route('locale.switch', 'ar') }}" class="block py-1 px-2 hover:bg-gray-100">AR</a>
                        <a href="{{ route('locale.switch', 'en') }}" class="block py-1 px-2 hover:bg-gray-100">EN</a>
                        <a href="{{ route('locale.switch', 'fr') }}" class="block py-1 px-2 hover:bg-gray-100">FR</a>
                    </div>
                </div>
                <button @click="mobileMenuOpen = true" type="button" class="inline-flex justify-center items-center p-2 rounded-full transition duration-150 ease-in-out text-zinc-400 hover:text-zinc-500 hover:bg-zinc-100 focus:outline-none focus:bg-zinc-100 focus:text-zinc-500">
                    <svg class="w-6 h-6" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 8h16M4 16h16"></path></svg>
                </button>
            </div>

            @include('theme::partials.menus.app')

        </div>
    </x-container>
    
    @include('theme::partials.menus.app-mobile')
</header>
