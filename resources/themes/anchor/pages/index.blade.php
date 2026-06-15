<?php
    use function Laravel\Folio\{middleware, name};
    name('home');

    if (request()->has('ref')) {
        session(['referral_code' => request('ref')]);
    }
?>

<x-layouts.marketing
    :seo="[
        'title' => 'Pointly Famille - Taches, points et recompenses pour les familles',
        'description' => 'Une application familiale bilingue francais/arabe pour suivre les taches, les points, les habitudes et les recompenses.',
        'image' => url('/og_image.png'),
        'type' => 'website'
    ]"
>
    <section class="bg-[#fbfaf6]">
        @if(session('referral_code') || request('ref'))
            <div class="border-b border-teal-200 bg-teal-50 px-4 py-3 text-center text-sm font-bold text-teal-900">
                {{ __('pointly.referrals.banner') }}
            </div>
        @endif
        <x-container>
            <div class="grid min-h-[calc(100svh-5rem)] items-center gap-12 py-10 lg:grid-cols-[1fr_0.92fr] lg:py-16">
                <div class="max-w-3xl">
                    <div class="inline-flex items-center gap-2 rounded-full border border-teal-200 bg-teal-50 px-4 py-2 text-xs font-black uppercase tracking-[0.18em] text-teal-800">
                        <span class="h-2 w-2 rounded-full bg-teal-600"></span>
                        Tunisie - Francais + العربية
                    </div>

                    <h1 class="mt-7 max-w-4xl text-5xl font-black leading-[0.98] tracking-tight text-slate-950 sm:text-6xl lg:text-7xl">
                        Les taches deviennent des points. Les points deviennent des habitudes.
                    </h1>

                    <p class="mt-6 max-w-2xl text-lg leading-8 text-slate-600">
                        Pointly Famille aide les parents a valider les taches, suivre les efforts et offrir des recompenses claires. Les enfants ont leur propre lien, sans email ni compte.
                    </p>

                    <div class="mt-8 flex flex-col gap-3 sm:flex-row">
                        <a href="{{ route('register') }}" wire:navigate class="inline-flex items-center justify-center rounded-full bg-slate-950 px-6 py-4 text-sm font-black text-white shadow-sm transition hover:bg-teal-800">
                            Creer ma famille
                        </a>
                        <a href="#how-it-works" class="inline-flex items-center justify-center rounded-full border border-slate-300 bg-white px-6 py-4 text-sm font-black text-slate-800 transition hover:border-slate-950">
                            Voir le fonctionnement
                        </a>
                    </div>

                    <div class="mt-8 grid max-w-xl grid-cols-3 gap-3 text-sm">
                        <div class="border-l-4 border-teal-500 bg-white px-4 py-3 shadow-sm">
                            <div class="font-black text-slate-950">2 min</div>
                            <div class="text-xs font-semibold text-slate-500">pour demarrer</div>
                        </div>
                        <div class="border-l-4 border-rose-500 bg-white px-4 py-3 shadow-sm">
                            <div class="font-black text-slate-950">0 compte</div>
                            <div class="text-xs font-semibold text-slate-500">pour enfant</div>
                        </div>
                        <div class="border-l-4 border-amber-500 bg-white px-4 py-3 shadow-sm">
                            <div class="font-black text-slate-950">TND</div>
                            <div class="text-xs font-semibold text-slate-500">pret localement</div>
                        </div>
                    </div>
                </div>

                <div class="relative mx-auto w-full max-w-md lg:max-w-lg">
                    <div class="absolute -right-4 top-8 hidden border border-slate-200 bg-white px-4 py-3 shadow-sm sm:block">
                        <p class="text-xs font-black uppercase tracking-[0.18em] text-slate-400">Parent</p>
                        <p class="mt-1 text-sm font-black text-slate-950">3 taches validees aujourd'hui</p>
                    </div>

                    <div class="border border-slate-200 bg-white p-3 shadow-2xl">
                        <div class="border border-slate-200 bg-[#eef8f5] p-4">
                            <div class="flex items-center justify-between">
                                <div>
                                    <p class="text-xs font-black uppercase tracking-[0.18em] text-teal-800">Tableau familial</p>
                                    <h2 class="mt-1 text-2xl font-black text-slate-950">Famille Ben Salem</h2>
                                </div>
                                <div class="grid h-12 w-12 place-items-center rounded-full bg-slate-950 text-lg font-black text-white">P</div>
                            </div>

                            <div class="mt-5 grid grid-cols-2 gap-3">
                                <div class="bg-white p-4 shadow-sm">
                                    <div class="flex items-center gap-3">
                                        <span class="grid h-10 w-10 place-items-center rounded-full bg-amber-100 text-xl">📚</span>
                                        <div>
                                            <p class="text-sm font-black text-slate-950">Yasmine</p>
                                            <p class="text-xs font-bold text-slate-500">85 points</p>
                                        </div>
                                    </div>
                                    <div class="mt-4 h-2 bg-slate-100">
                                        <div class="h-2 w-3/4 bg-teal-600"></div>
                                    </div>
                                </div>

                                <div class="bg-white p-4 shadow-sm">
                                    <div class="flex items-center gap-3">
                                        <span class="grid h-10 w-10 place-items-center rounded-full bg-rose-100 text-xl">⚽</span>
                                        <div>
                                            <p class="text-sm font-black text-slate-950">Amine</p>
                                            <p class="text-xs font-bold text-slate-500">42 points</p>
                                        </div>
                                    </div>
                                    <div class="mt-4 h-2 bg-slate-100">
                                        <div class="h-2 w-1/2 bg-rose-500"></div>
                                    </div>
                                </div>
                            </div>

                            <div class="mt-3 space-y-2">
                                <div class="flex items-center justify-between bg-white px-4 py-3 shadow-sm">
                                    <div class="flex items-center gap-3">
                                        <span class="text-lg">🎒</span>
                                        <span class="text-sm font-black text-slate-800">Preparer le cartable</span>
                                    </div>
                                    <span class="text-sm font-black text-teal-700">+5</span>
                                </div>
                                <div class="flex items-center justify-between bg-white px-4 py-3 shadow-sm">
                                    <div class="flex items-center gap-3">
                                        <span class="text-lg">🧹</span>
                                        <span class="text-sm font-black text-slate-800">Ranger la chambre</span>
                                    </div>
                                    <span class="text-sm font-black text-teal-700">+10</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="absolute -bottom-6 -left-4 border border-slate-200 bg-white px-4 py-3 shadow-sm">
                        <p class="text-xs font-black uppercase tracking-[0.18em] text-rose-600">Enfant</p>
                        <p dir="rtl" class="mt-1 text-sm font-black text-slate-950">أريد مكافأة الشاشة</p>
                    </div>
                </div>
            </div>
        </x-container>
    </section>

    <section id="how-it-works" class="border-y border-slate-200 bg-white py-16 sm:py-24">
        <x-container>
            <div class="max-w-2xl">
                <p class="text-sm font-black uppercase tracking-[0.22em] text-teal-700">Flux simple</p>
                <h2 class="mt-3 text-3xl font-black tracking-tight text-slate-950 sm:text-5xl">Une routine familiale, pas un tableau complique.</h2>
            </div>

            <div class="mt-10 grid gap-4 md:grid-cols-3">
                @foreach([
                    ['01', 'Configurez la famille', 'Ajoutez les enfants, les avatars et les taches adaptees a leur age.'],
                    ['02', 'Validez les efforts', 'Un parent choisit un enfant, valide une tache et les points montent tout de suite.'],
                    ['03', 'Recompensez clairement', 'Les enfants voient leurs objectifs et reclament une recompense quand ils ont assez de points.'],
                ] as [$step, $title, $copy])
                    <div class="border border-slate-200 bg-[#fbfaf6] p-6">
                        <div class="text-sm font-black text-rose-600">{{ $step }}</div>
                        <h3 class="mt-5 text-xl font-black text-slate-950">{{ $title }}</h3>
                        <p class="mt-3 text-sm leading-6 text-slate-600">{{ $copy }}</p>
                    </div>
                @endforeach
            </div>
        </x-container>
    </section>

    <section id="features" class="bg-[#f4f7f6] py-16 sm:py-24">
        <x-container>
            <div class="grid gap-10 lg:grid-cols-[0.8fr_1.2fr]">
                <div>
                    <p class="text-sm font-black uppercase tracking-[0.22em] text-rose-700">Fonctionnalites</p>
                    <h2 class="mt-3 text-3xl font-black tracking-tight text-slate-950 sm:text-5xl">Concu pour les parents presses et les enfants curieux.</h2>
                    <p class="mt-5 text-base leading-7 text-slate-600">
                        Le design utilise Wave pour l'auth, les profils, les roles, le billing et l'admin, avec une experience produit differente de Pointly.family.
                    </p>
                </div>

                <div class="grid gap-4 sm:grid-cols-2">
                    @foreach([
                        ['🎯', 'Taches avec points', 'Chaque tache a un emoji, une valeur et des enfants assignes.'],
                        ['🏆', 'Recompenses', 'Les enfants transforment les points en recompenses definies par les parents.'],
                        ['🔥', 'Series et bonus', 'Streaks, doublage du jour et bonus pour garder la motivation.'],
                        ['🔗', 'Lien enfant', 'Un lien prive suffit. Pas d email enfant, pas de mot de passe enfant.'],
                        ['📊', 'Insights', 'Vue hebdomadaire par enfant, points gagnes et taches les plus faites.'],
                        ['🌍', 'Bilingue', 'Francais et arabe, avec RTL complet pour l interface arabe.'],
                    ] as [$icon, $title, $copy])
                        <div class="border border-slate-200 bg-white p-5 shadow-sm">
                            <div class="text-2xl">{{ $icon }}</div>
                            <h3 class="mt-4 text-lg font-black text-slate-950">{{ $title }}</h3>
                            <p class="mt-2 text-sm leading-6 text-slate-600">{{ $copy }}</p>
                        </div>
                    @endforeach
                </div>
            </div>
        </x-container>
    </section>

    <section id="local" class="border-y border-slate-200 bg-white py-16 sm:py-24">
        <x-container>
            <div class="grid gap-8 lg:grid-cols-2">
                <div class="border border-slate-200 bg-[#fbfaf6] p-6">
                    <p class="text-sm font-black uppercase tracking-[0.22em] text-teal-700">Version francaise</p>
                    <h2 class="mt-3 text-3xl font-black text-slate-950">Des mots simples pour la maison.</h2>
                    <div class="mt-6 space-y-3">
                        <div class="flex justify-between bg-white px-4 py-3"><span class="font-bold">Valider une tache</span><span class="text-teal-700 font-black">+10 pts</span></div>
                        <div class="flex justify-between bg-white px-4 py-3"><span class="font-bold">Ranger la chambre</span><span class="text-slate-500">Tous les jours</span></div>
                        <div class="flex justify-between bg-white px-4 py-3"><span class="font-bold">30 minutes d'ecran</span><span class="text-rose-600 font-black">80 pts</span></div>
                    </div>
                </div>

                <div dir="rtl" class="border border-slate-200 bg-slate-950 p-6 text-white">
                    <p class="text-sm font-black uppercase tracking-[0.22em] text-amber-200">النسخة العربية</p>
                    <h2 class="mt-3 text-3xl font-black">واجهة واضحة من اليمين إلى اليسار.</h2>
                    <div class="mt-6 space-y-3">
                        <div class="flex justify-between bg-white/10 px-4 py-3"><span class="font-bold">تسجيل مهمة</span><span class="font-black text-teal-200">+10 نقاط</span></div>
                        <div class="flex justify-between bg-white/10 px-4 py-3"><span class="font-bold">ترتيب الغرفة</span><span class="text-slate-300">كل يوم</span></div>
                        <div class="flex justify-between bg-white/10 px-4 py-3"><span class="font-bold">30 دقيقة شاشة</span><span class="font-black text-rose-200">80 نقطة</span></div>
                    </div>
                </div>
            </div>
        </x-container>
    </section>

    <section id="pricing" class="bg-[#fbfaf6] py-16 sm:py-24">
        <x-container>
            <div class="mx-auto max-w-2xl text-center">
                <p class="text-sm font-black uppercase tracking-[0.22em] text-teal-700">Prix Tunisie</p>
                <h2 class="mt-3 text-3xl font-black tracking-tight text-slate-950 sm:text-5xl">Commencez gratuit. Passez Pro quand la famille grandit.</h2>
            </div>

            <div class="mx-auto mt-10 grid max-w-4xl gap-4 md:grid-cols-2">
                <div class="border border-slate-200 bg-white p-6 shadow-sm">
                    <h3 class="text-2xl font-black text-slate-950">Gratuit</h3>
                    <p class="mt-2 text-sm font-semibold text-slate-500">Pour tester a la maison.</p>
                    <p class="mt-6 text-4xl font-black text-slate-950">0 TND</p>
                    <ul class="mt-6 space-y-3 text-sm font-semibold text-slate-600">
                        <li>2 enfants</li>
                        <li>5 taches actives</li>
                        <li>3 recompenses actives</li>
                        <li>Liens enfant inclus</li>
                    </ul>
                </div>

                <div class="border border-slate-950 bg-slate-950 p-6 text-white shadow-sm">
                    <h3 class="text-2xl font-black">Pro Famille</h3>
                    <p class="mt-2 text-sm font-semibold text-slate-300">Pour les familles qui utilisent l app chaque semaine.</p>
                    <p class="mt-6 text-4xl font-black">TND <span class="text-teal-200">a definir</span></p>
                    <ul class="mt-6 space-y-3 text-sm font-semibold text-slate-200">
                        <li>Enfants, taches et recompenses illimites</li>
                        <li>Filtrage des taches par enfant</li>
                        <li>Doubler epingle par les parents</li>
                        <li>Insights avances et billing Wave</li>
                    </ul>
                </div>
            </div>
        </x-container>
    </section>
</x-layouts.marketing>
