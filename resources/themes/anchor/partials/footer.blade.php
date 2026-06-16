<footer class="border-t border-[#ece3d2] bg-[#faf8f5]">
    <div class="mx-auto max-w-7xl px-5 py-12 md:px-10">
        <div class="flex flex-col items-center gap-6 text-center md:flex-row md:justify-between md:text-left">
            <div class="flex items-center gap-2.5">
                <img src="/img/batal-logo.png" alt="Batal" width="28" height="28" class="h-7 w-7 rounded-lg object-cover" draggable="false" />
                <span class="font-display text-lg font-bold text-[#2a2622]">Batal</span>
            </div>

            <nav class="flex flex-wrap items-center justify-center gap-x-6 gap-y-2 text-sm font-semibold text-[#6b6158]">
                <a href="{{ route('home') }}#how-it-works" class="hover:text-[#2a2622]">{{ __('pointly.marketing.nav.how_it_works') }}</a>
                <a href="{{ route('home') }}#pricing" class="hover:text-[#2a2622]">{{ __('pointly.marketing.nav.pricing') }}</a>
                <a href="{{ route('home') }}#faq" class="hover:text-[#2a2622]">FAQ</a>
                <a href="/privacy" class="hover:text-[#2a2622]">{{ __('pointly.marketing.footer.privacy') }}</a>
                <a href="/terms" class="hover:text-[#2a2622]">{{ __('pointly.marketing.footer.terms') }}</a>
            </nav>
        </div>

        <p class="mt-8 text-center text-xs font-semibold text-[#9a8e7b] md:text-left">
            &copy; {{ date('Y') }} Batal. {{ __('pointly.marketing.footer.rights') }}
        </p>
    </div>
</footer>
