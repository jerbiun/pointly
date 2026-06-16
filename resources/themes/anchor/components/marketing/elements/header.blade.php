<header
    x-data="{ mobileMenuOpen: false }"
    x-init="window.addEventListener('resize', () => { if (window.innerWidth > 767) mobileMenuOpen = false; })"
    class="pointly-nav border-b border-[#ece3d2]/60"
>
    <div class="mx-auto flex max-w-7xl items-center justify-between gap-6 px-5 py-4 md:px-10 md:py-5">
        <x-logo-pointly />

        <div class="flex items-center gap-6">
            <nav class="hidden items-center gap-6 md:flex">
                <a href="{{ route('home') }}#how-it-works" class="pointly-nav-link">{{ __('pointly.marketing.nav.how_it_works') }}</a>
                <a href="{{ route('home') }}#pricing" class="pointly-nav-link">{{ __('pointly.marketing.nav.pricing') }}</a>
                <a href="{{ route('home') }}#faq" class="pointly-nav-link">FAQ</a>
            </nav>

            <div class="hidden md:block">
                @guest
                    <a href="{{ route('login') }}" wire:navigate class="pointly-signin-btn">{{ __('pointly.marketing.nav.sign_in') }}</a>
                @else
                    <a href="{{ route('dashboard') }}" wire:navigate class="pointly-signin-btn">{{ __('pointly.nav.dashboard') }}</a>
                @endguest
            </div>

            <div class="hidden items-center gap-2 md:flex">
                <a href="{{ route('locale.switch', ['locale' => 'fr']) }}" class="pointly-nav-link {{ app()->getLocale() === 'fr' ? '!text-[#2a2622] !font-bold' : '' }}">FR</a>
                <span class="text-[#c4baa8]">/</span>
                <a href="{{ route('locale.switch', ['locale' => 'ar']) }}" class="pointly-nav-link {{ app()->getLocale() === 'ar' ? '!text-[#2a2622] !font-bold' : '' }}">AR</a>
            </div>

            <button
                type="button"
                @click="mobileMenuOpen = !mobileMenuOpen"
                class="grid h-10 w-10 place-items-center rounded-xl border border-[#e8dfc8] bg-white text-[#2a2622] md:hidden"
                aria-label="Menu"
            >
                <svg x-show="!mobileMenuOpen" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 7h16M4 12h16M4 17h16" />
                </svg>
                <svg x-show="mobileMenuOpen" x-cloak class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18 18 6M6 6l12 12" />
                </svg>
            </button>
        </div>
    </div>

    <div x-show="mobileMenuOpen" x-cloak class="pointly-mobile-menu px-5 md:hidden">
        <a @click="mobileMenuOpen = false" href="{{ route('home') }}#how-it-works">{{ __('pointly.marketing.nav.how_it_works') }}</a>
        <a @click="mobileMenuOpen = false" href="{{ route('home') }}#pricing">{{ __('pointly.marketing.nav.pricing') }}</a>
        <a @click="mobileMenuOpen = false" href="{{ route('home') }}#faq">FAQ</a>
        <div class="flex items-center gap-3 py-2">
            <a href="{{ route('locale.switch', ['locale' => 'fr']) }}" class="{{ app()->getLocale() === 'fr' ? 'font-bold text-[#2a2622]' : '' }}">FR</a>
            <a href="{{ route('locale.switch', ['locale' => 'ar']) }}" class="{{ app()->getLocale() === 'ar' ? 'font-bold text-[#2a2622]' : '' }}">AR</a>
        </div>
        @guest
            <a href="{{ route('login') }}" wire:navigate class="!text-[#2a2622] !font-bold">{{ __('pointly.marketing.nav.sign_in') }}</a>
            <a href="{{ route('register') }}" wire:navigate class="pointly-cta-btn !w-full !justify-center !text-center !mt-2">{{ __('pointly.marketing.hero.cta') }}</a>
        @else
            <a href="{{ route('dashboard') }}" wire:navigate class="pointly-signin-btn !w-full !justify-center !text-center !mt-2">{{ __('pointly.nav.dashboard') }}</a>
        @endguest
    </div>
</header>
