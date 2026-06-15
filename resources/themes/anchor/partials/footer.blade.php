<footer class="border-t border-slate-200 bg-slate-950 text-white">
    <x-container>
        <div class="grid gap-10 py-12 md:grid-cols-[1.3fr_2fr]">
            <div>
                <x-logo class="text-white" />
                <p class="mt-5 max-w-sm text-sm leading-6 text-slate-300">
                    Une application familiale pour transformer les taches quotidiennes en points, habitudes et recompenses. Construite sur Wave, adaptee aux familles en Tunisie.
                </p>
                <div class="mt-6 inline-flex rounded-full border border-white/15 bg-white/10 px-4 py-2 text-xs font-bold text-teal-100">
                    Francais + العربية
                </div>
            </div>

            <div class="grid gap-8 sm:grid-cols-3">
                <div>
                    <h3 class="text-sm font-black uppercase tracking-[0.18em] text-teal-200">Produit</h3>
                    <ul class="mt-4 space-y-3 text-sm text-slate-300">
                        <li><a href="{{ route('home') }}#how-it-works" class="hover:text-white">Comment ca marche</a></li>
                        <li><a href="{{ route('home') }}#features" class="hover:text-white">Fonctionnalites</a></li>
                        <li><a href="{{ route('home') }}#pricing" class="hover:text-white">Prix</a></li>
                    </ul>
                </div>
                <div>
                    <h3 class="text-sm font-black uppercase tracking-[0.18em] text-rose-200">App</h3>
                    <ul class="mt-4 space-y-3 text-sm text-slate-300">
                        @guest
                            <li><a href="{{ route('login') }}" wire:navigate class="hover:text-white">Connexion</a></li>
                            <li><a href="{{ route('register') }}" wire:navigate class="hover:text-white">Creer un compte</a></li>
                        @else
                            <li><a href="{{ route('dashboard') }}" wire:navigate class="hover:text-white">Tableau de bord</a></li>
                        @endguest
                        <li><a href="{{ route('blog') }}" wire:navigate class="hover:text-white">Blog</a></li>
                    </ul>
                </div>
                <div>
                    <h3 class="text-sm font-black uppercase tracking-[0.18em] text-amber-200">Legal</h3>
                    <ul class="mt-4 space-y-3 text-sm text-slate-300">
                        <li><a href="/privacy" class="hover:text-white">Confidentialite</a></li>
                        <li><a href="/terms" class="hover:text-white">Conditions</a></li>
                        <li><a href="mailto:hello@pointly.tn" class="hover:text-white">Contact</a></li>
                    </ul>
                </div>
            </div>
        </div>

        <div class="flex flex-col gap-3 border-t border-white/10 py-6 text-xs text-slate-400 sm:flex-row sm:items-center sm:justify-between">
            <p>&copy; {{ date('Y') }} Pointly Famille. Tous droits reserves.</p>
            <p>Base Wave + design original pour la version Tunisie.</p>
        </div>
    </x-container>
</footer>
