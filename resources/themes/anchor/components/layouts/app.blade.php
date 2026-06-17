<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}">
<head>
    @include('theme::partials.head', ['seo' => ($seo ?? null) ])
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Fredoka:wght@600;700&family=Nunito:wght@600;700;800&display=swap" rel="stylesheet" />
    <!-- Used to add dark mode right away, adding here prevents any flicker -->
    <script>
        if (typeof(Storage) !== "undefined") {
            if(localStorage.getItem('theme') && localStorage.getItem('theme') == 'dark'){
                document.documentElement.classList.add('dark');
            }
        }
        document.addEventListener("livewire:navigated", () => {
            if (localStorage.getItem('theme') === 'dark') {
                document.documentElement.classList.add('dark');
            } else {
                document.documentElement.classList.remove('dark');
            }
        });
    </script>
</head>
<body x-data class="pointly-app flex flex-col lg:min-h-screen @if(config('wave.dev_bar')){{ 'pb-10' }}@endif">

    <a href="#main-content" class="sr-only focus:not-sr-only focus:absolute focus:left-4 focus:top-4 focus:z-50 focus:rounded-lg focus:bg-slate-950 focus:px-4 focus:py-2 focus:text-sm focus:font-bold focus:text-white">{{ __('pointly.accessibility.skip_to_content') }}</a>

    <x-app.sidebar />

    <div class="flex flex-col pl-0 min-h-screen justify-stretch lg:pl-64">
        {{-- Mobile Header --}}
        <header class="lg:hidden px-5 block flex justify-between sticky top-0 z-40 bg-gray-50 dark:bg-zinc-900 -mb-px border-b border-zinc-200/70 dark:border-zinc-700 h-[72px] items-center">
            <div class="flex items-center space-x-2">
                <div x-data="{ open: false }" class="relative z-50">
                    <button x-on:click="open = !open" class="flex items-center text-zinc-700 dark:text-zinc-200 hover:text-zinc-900 dark:hover:text-white px-2 py-1 bg-gray-200 dark:bg-zinc-700 rounded">
                        {{ strtoupper(app()->getLocale()) }}
                        <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                    </button>
                    <div x-show="open" @click.away="open = false" class="absolute left-0 mt-2 w-24 bg-white dark:bg-zinc-800 shadow-lg rounded-md p-2 z-50 text-sm border dark:border-zinc-700" style="display: none;">
                        <a href="{{ route('locale.switch', 'ar') }}" class="block py-1 px-2 hover:bg-gray-100 dark:hover:bg-zinc-700">AR</a>
                        <a href="{{ route('locale.switch', 'en') }}" class="block py-1 px-2 hover:bg-gray-100 dark:hover:bg-zinc-700">EN</a>
                        <a href="{{ route('locale.switch', 'fr') }}" class="block py-1 px-2 hover:bg-gray-100 dark:hover:bg-zinc-700">FR</a>
                    </div>
                </div>
                <button x-on:click="window.dispatchEvent(new CustomEvent('open-sidebar'))" class="flex flex-shrink-0 justify-center items-center w-10 h-10 rounded-md text-zinc-700 dark:text-zinc-200 hover:bg-gray-200/70 dark:hover:bg-zinc-700/70">
                    <svg class="w-5 h-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 9h16.5m-16.5 6.75h16.5" /></svg>
                </button>
            </div>
            <x-app.user-menu position="top" />
        </header>
        {{-- End Mobile Header --}}
        <main id="main-content" class="flex flex-col flex-1 xl:px-0 lg:pt-4 lg:h-screen">
            <div class="overflow-hidden flex-1 h-full bg-[#faf8f5] border-t border-l-0 lg:border-l lg:rounded-tl-xl border-slate-200/70">
                <div class="px-5 w-full h-full sm:px-8 lg:overflow-y-scroll scrollbar-hidden lg:pt-5 lg:px-5">
                    {{ $slot }}
                </div>
            </div>
        </main>
    </div>

    @livewire('notifications')
    @if(!auth()->guest() && auth()->user()->hasChangelogNotifications())
        @include('theme::partials.changelogs')
    @endif
    @include('theme::partials.footer-scripts')
    {{ $javascript ?? '' }}
    

</body>
</html>

