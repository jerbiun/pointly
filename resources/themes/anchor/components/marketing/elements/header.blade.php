<header
    x-data="{ mobileMenuOpen: false, scrolled: false }"
    x-init="
        const update = () => scrolled = window.pageYOffset > 8;
        update();
        window.addEventListener('scroll', update, { passive: true });
        window.addEventListener('resize', () => { if (window.innerWidth > 768) mobileMenuOpen = false; });
    "
    :class="{ 'border-slate-200/70 bg-[#fbfaf6]/90 shadow-sm backdrop-blur-xl' : scrolled, 'border-transparent bg-[#fbfaf6]/80 backdrop-blur-xl' : !scrolled }"
    class="sticky top-0 z-50 border-b"
>
    <x-container>
        <div class="flex h-20 items-center justify-between gap-6">
            <a href="{{ route('home') }}" wire:navigate class="shrink-0">
                <x-logo />
            </a>

            <nav class="hidden items-center gap-7 text-sm font-bold text-slate-600 md:flex">
                <a href="{{ route('home') }}#how-it-works" class="transition hover:text-slate-950">Comment ca marche</a>
                <a href="{{ route('home') }}#features" class="transition hover:text-slate-950">Fonctionnalites</a>
                <a href="{{ route('home') }}#pricing" class="transition hover:text-slate-950">Prix</a>
                <a href="{{ route('home') }}#local" class="transition hover:text-slate-950">FR / AR</a>
            </nav>

            <div class="hidden items-center gap-3 md:flex">
                <div x-data="{ open: false }" class="relative">
                    <button x-on:click="open = !open" class="flex items-center text-slate-700 hover:text-slate-950 font-bold text-sm">
                        {{ strtoupper(app()->getLocale()) }}
                        <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                    </button>
                    <div x-show="open" @click.away="open = false" class="absolute right-0 mt-2 w-24 bg-white shadow-lg rounded-md p-1 z-50 text-sm border border-slate-100" style="display: none;">
                        <a href="{{ route('locale.switch', 'ar') }}" class="block py-1 px-2 hover:bg-gray-100">AR</a>
                        <a href="{{ route('locale.switch', 'en') }}" class="block py-1 px-2 hover:bg-gray-100">EN</a>
                        <a href="{{ route('locale.switch', 'fr') }}" class="block py-1 px-2 hover:bg-gray-100">FR</a>
                    </div>
                </div>
                @guest
                    <a href="{{ route('login') }}" wire:navigate class="rounded-full px-4 py-2 text-sm font-bold text-slate-700 transition hover:bg-white hover:text-slate-950">
                        Connexion
                    </a>
                    <a href="{{ route('register') }}" wire:navigate class="rounded-full bg-slate-950 px-5 py-2.5 text-sm font-black text-white shadow-sm transition hover:bg-teal-800">
                        Commencer
                    </a>
                @else
                    <a href="{{ route('dashboard') }}" wire:navigate class="rounded-full bg-slate-950 px-5 py-2.5 text-sm font-black text-white shadow-sm transition hover:bg-teal-800">
                        Tableau de bord
                    </a>
                @endguest
            </div>

            <button
                type="button"
                @click="mobileMenuOpen = !mobileMenuOpen"
                class="grid h-11 w-11 place-items-center rounded-full border border-slate-200 bg-white text-slate-800 shadow-sm md:hidden"
                aria-label="Open menu"
            >
                <div x-data="{ open: false }" class="relative">
                    <button x-on:click.stop="open = !open" class="text-xs font-bold">{{ strtoupper(app()->getLocale()) }}</button>
                    <div x-show="open" @click.away="open = false" class="absolute right-0 mt-8 w-20 bg-white shadow-lg rounded-md p-1 z-50 text-xs border border-slate-100" style="display: none;">
                        <a href="{{ route('locale.switch', 'ar') }}" class="block py-1 px-2 hover:bg-gray-100">AR</a>
                        <a href="{{ route('locale.switch', 'en') }}" class="block py-1 px-2 hover:bg-gray-100">EN</a>
                        <a href="{{ route('locale.switch', 'fr') }}" class="block py-1 px-2 hover:bg-gray-100">FR</a>
                    </div>
                </div>
            </button>
        </div>

        <div x-show="mobileMenuOpen" x-cloak class="border-t border-slate-200 py-4 md:hidden">
            <nav class="grid gap-2 text-sm font-bold text-slate-700">
                <a @click="mobileMenuOpen = false" href="{{ route('home') }}#how-it-works" class="rounded-xl px-3 py-3 hover:bg-white">Comment ca marche</a>
                <a @click="mobileMenuOpen = false" href="{{ route('home') }}#features" class="rounded-xl px-3 py-3 hover:bg-white">Fonctionnalites</a>
                <a @click="mobileMenuOpen = false" href="{{ route('home') }}#pricing" class="rounded-xl px-3 py-3 hover:bg-white">Prix</a>
                <a @click="mobileMenuOpen = false" href="{{ route('home') }}#local" class="rounded-xl px-3 py-3 hover:bg-white">Francais / Arabe</a>
                @guest
                    <a href="{{ route('login') }}" wire:navigate class="rounded-xl px-3 py-3 hover:bg-white">Connexion</a>
                    <a href="{{ route('register') }}" wire:navigate class="rounded-xl bg-slate-950 px-4 py-3 text-center text-white">Commencer</a>
                @else
                    <a href="{{ route('dashboard') }}" wire:navigate class="rounded-xl bg-slate-950 px-4 py-3 text-center text-white">Tableau de bord</a>
                @endguest
            </nav>
        </div>
    </x-container>
</header>
