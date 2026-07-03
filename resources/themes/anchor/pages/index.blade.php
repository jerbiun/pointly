<?php
    use App\Models\Household;
    use function Laravel\Folio\{middleware, name};
    name('home');

    if (request()->has('ref')) {
        session(['referral_code' => request('ref')]);
    }

    $referrerHousehold = null;
    $refCode = session('referral_code') ?? request('ref');
    if ($refCode) {
        $referrerHousehold = Household::where('referral_code', strtoupper($refCode))->first();
    }

    $demoSlides = [
        [
            'headline' => __('pointly.marketing.demo.slides.control.title'),
            'body' => __('pointly.marketing.demo.slides.control.body'),
            'screen' => 'parent',
        ],
        [
            'headline' => __('pointly.marketing.demo.slides.taps.title'),
            'body' => __('pointly.marketing.demo.slides.taps.body'),
            'screen' => 'log',
        ],
        [
            'headline' => __('pointly.marketing.demo.slides.kid.title'),
            'body' => __('pointly.marketing.demo.slides.kid.body'),
            'screen' => 'kid',
        ],
    ];

    $testimonials = [
        ['text' => __('pointly.marketing.testimonials.items.0.text'), 'name' => 'Sarah M.', 'role' => __('pointly.marketing.testimonials.items.0.role')],
        ['text' => __('pointly.marketing.testimonials.items.1.text'), 'name' => 'James T.', 'role' => __('pointly.marketing.testimonials.items.1.role')],
        ['text' => __('pointly.marketing.testimonials.items.2.text'), 'name' => 'Priya K.', 'role' => __('pointly.marketing.testimonials.items.2.role')],
    ];

    $valueBlocks = [
        [
            'title' => __('pointly.marketing.value.blocks.parents.title'),
            'copy' => __('pointly.marketing.value.blocks.parents.copy'),
            'points' => [
                __('pointly.marketing.value.blocks.parents.points.0'),
                __('pointly.marketing.value.blocks.parents.points.1'),
                __('pointly.marketing.value.blocks.parents.points.2'),
            ],
        ],
        [
            'title' => __('pointly.marketing.value.blocks.kids.title'),
            'copy' => __('pointly.marketing.value.blocks.kids.copy'),
            'points' => [
                __('pointly.marketing.value.blocks.kids.points.0'),
                __('pointly.marketing.value.blocks.kids.points.1'),
                __('pointly.marketing.value.blocks.kids.points.2'),
            ],
        ],
    ];

    $onboardingSteps = [
        ['emoji' => '🏠', 'title' => __('pointly.marketing.onboarding.steps.0.title'), 'copy' => __('pointly.marketing.onboarding.steps.0.copy')],
        ['emoji' => '✅', 'title' => __('pointly.marketing.onboarding.steps.1.title'), 'copy' => __('pointly.marketing.onboarding.steps.1.copy')],
        ['emoji' => '🎉', 'title' => __('pointly.marketing.onboarding.steps.2.title'), 'copy' => __('pointly.marketing.onboarding.steps.2.copy')],
        ['emoji' => '📈', 'title' => __('pointly.marketing.onboarding.steps.3.title'), 'copy' => __('pointly.marketing.onboarding.steps.3.copy')],
    ];

    $faqs = [
        ['q' => __('pointly.marketing.faq.items.0.q'), 'a' => __('pointly.marketing.faq.items.0.a')],
        ['q' => __('pointly.marketing.faq.items.1.q'), 'a' => __('pointly.marketing.faq.items.1.a')],
        ['q' => __('pointly.marketing.faq.items.2.q'), 'a' => __('pointly.marketing.faq.items.2.a')],
        ['q' => __('pointly.marketing.faq.items.3.q'), 'a' => __('pointly.marketing.faq.items.3.a')],
        ['q' => __('pointly.marketing.faq.items.4.q'), 'a' => __('pointly.marketing.faq.items.4.a')],
        ['q' => __('pointly.marketing.faq.items.5.q'), 'a' => __('pointly.marketing.faq.items.5.a')],
    ];
?>

<x-layouts.marketing
    :seo="[
        'title' => __('pointly.marketing.seo.title'),
        'description' => __('pointly.marketing.seo.description'),
        'image' => url('/og_image.png'),
        'type' => 'website'
    ]"
>
    @if(session('referral_code') || request('ref'))
        <div class="border-b border-[#f5a623]/30 bg-[#fff8ec] px-4 py-3 text-center text-sm font-bold text-[#2a2622]">
            {{ __('pointly.referrals.invited_by', [
                'name' => $referrerHousehold?->referral_page_name ?: __('pointly.referrals.page_name_default'),
            ]) }}
        </div>
    @endif

    {{-- Hero --}}
    <section class="pointly-hero-section bg-[#faf8f5]">
        <div class="mx-auto max-w-3xl">
            <div class="pointly-hero-toast">
                <div class="flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-[#ffe9d4] text-base">🦁</div>
                <span class="text-[0.8125rem] font-bold text-[#2a2622]">{{ __('pointly.marketing.hero.toast') }}</span>
                <span class="text-[0.8125rem] font-bold text-[#f5a623]">+10 pts ⭐</span>
            </div>

            <h1 class="pointly-hero-h1 font-display">
                <span class="relative inline-block">
                    {{ __('pointly.marketing.hero.title_line_1') }}
                    <span class="pointly-hero-underline">
                        <svg viewBox="0 0 200 14" width="200" height="14" aria-hidden="true">
                            <path d="M4 8 Q 50 2, 100 6 T 196 8" fill="none" stroke="#F5A623" stroke-width="3.5" stroke-linecap="round"/>
                        </svg>
                    </span>
                </span>
                <br>
                {{ __('pointly.marketing.hero.title_line_2') }}
            </h1>

            <p class="pointly-hero-sub">
                {{ __('pointly.marketing.hero.subtitle') }}
            </p>

            <a href="{{ route('register') }}" wire:navigate class="pointly-cta-btn">{{ __('pointly.marketing.hero.cta') }}</a>

            <a href="/pointly-android.apk" download class="pointly-android-btn">
                <svg viewBox="0 0 24 24" width="22" height="22" fill="currentColor" aria-hidden="true">
                    <path d="M17.523 15.341c-.583 0-1.057-.473-1.057-1.057 0-.583.474-1.057 1.057-1.057.584 0 1.057.474 1.057 1.057 0 .584-.473 1.057-1.057 1.057m-11.046 0c-.583 0-1.057-.473-1.057-1.057 0-.583.474-1.057 1.057-1.057.584 0 1.057.474 1.057 1.057 0 .584-.473 1.057-1.057 1.057m11.43-6.063l2.108-3.652a.42.42 0 00-.153-.573.42.42 0 00-.573.154l-2.135 3.698c-1.62-.741-3.446-1.155-5.354-1.155s-3.734.414-5.354 1.155L4.311 5.207a.42.42 0 00-.573-.154.42.42 0 00-.154.573l2.108 3.652C2.073 11.387.225 14.704 0 18.5h24c-.225-3.796-2.073-7.113-5.093-9.222"/>
                </svg>
                <span>{{ __('pointly.marketing.android.download') }}</span>
            </a>

            <p class="pointly-hero-trust">{{ __('pointly.marketing.hero.trust') }}</p>
        </div>
    </section>

    {{-- How it works --}}
    <section id="how-it-works" x-data="{
        slide: 0,
        total: {{ count($demoSlides) }},
        init() {
            setInterval(() => { this.slide = (this.slide + 1) % this.total; }, 5000);
        }
    }" class="bg-[#faf8f5]">
        {{-- Desktop --}}
        <div class="pointly-demo-desktop">
            <div class="mx-auto grid max-w-6xl items-center gap-16 px-10 py-20 lg:grid-cols-2">
                <div>
                    <div class="relative mb-4 h-[7.5rem]">
                        @foreach($demoSlides as $i => $slide)
                            <h2
                                class="font-display absolute inset-x-0 top-0 text-[clamp(1.875rem,4.5vw,3.25rem)] font-bold leading-tight tracking-tight text-[#2a2622]"
                                x-show="slide === {{ $i }}"
                                x-transition:enter="transition ease-out duration-400"
                                x-transition:enter-start="opacity-0"
                                x-transition:enter-end="opacity-100"
                            >{{ $slide['headline'] }}</h2>
                        @endforeach
                    </div>
                    <div class="relative mb-7 h-[6.25rem]">
                        @foreach($demoSlides as $i => $slide)
                            <p
                                class="absolute inset-x-0 top-0 max-w-sm text-lg leading-relaxed text-[#6b6158]"
                                x-show="slide === {{ $i }}"
                                x-transition:enter="transition ease-out duration-450"
                                x-transition:enter-start="opacity-0 translate-y-2"
                                x-transition:enter-end="opacity-100 translate-y-0"
                            >{{ $slide['body'] }}</p>
                        @endforeach
                    </div>
                    <div class="flex gap-2">
                        @foreach($demoSlides as $i => $slide)
                            <button
                                type="button"
                                @click="slide = {{ $i }}"
                                class="h-2 rounded-full transition-all duration-300"
                                :class="slide === {{ $i }} ? 'w-6 bg-[#2a2622]' : 'w-2 bg-[#d4ccbb]'"
                                aria-label="Slide {{ $i + 1 }}"
                            ></button>
                        @endforeach
                    </div>
                </div>

                <div class="flex justify-center">
                    <div class="pointly-phone w-[300px]">
                        <div class="pointly-phone-screen">
                            @foreach($demoSlides as $i => $slide)
                                <div x-show="slide === {{ $i }}" class="h-full" x-transition.opacity.duration.450ms>
                                    @include('theme::components.marketing.screens.' . $slide['screen'])
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Mobile --}}
        <div class="pointly-demo-mobile px-5 py-12">
            <div class="mx-auto flex max-w-sm flex-col items-center gap-7">
                <div class="pointly-phone w-[min(82vw,300px)]">
                    <div class="pointly-phone-screen">
                        @foreach($demoSlides as $i => $slide)
                            <div x-show="slide === {{ $i }}" class="h-full" x-transition.opacity.duration.450ms>
                                @include('theme::components.marketing.screens.' . $slide['screen'])
                            </div>
                        @endforeach
                    </div>
                </div>

                <div class="relative h-11 w-full text-center">
                    @foreach($demoSlides as $i => $slide)
                        <h2
                            class="font-display absolute inset-x-0 top-0 text-xl font-bold leading-snug text-[#2a2622]"
                            x-show="slide === {{ $i }}"
                            x-transition
                        >{{ $slide['headline'] }}</h2>
                    @endforeach
                </div>

                <div class="flex gap-1.5">
                    @foreach($demoSlides as $i => $slide)
                        <button
                            type="button"
                            @click="slide = {{ $i }}"
                            class="h-[7px] rounded-full transition-all duration-300"
                            :class="slide === {{ $i }} ? 'w-5 bg-[#2a2622]' : 'w-[7px] bg-[#d4ccbb]'"
                        ></button>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    {{-- Value blocks --}}
    <section class="bg-white py-[clamp(2.75rem,8vw,5rem)]">
        <div class="mx-auto max-w-6xl px-5 md:px-10">
            <div class="mb-8 text-center">
                <p class="mb-2 text-xs font-bold uppercase tracking-[0.18em] text-[#9a8e7b]">{{ __('pointly.marketing.value.kicker') }}</p>
                <h2 class="font-display text-[clamp(1.75rem,4vw,2.5rem)] font-bold tracking-tight text-[#2a2622]">
                    {{ __('pointly.marketing.value.title') }}
                </h2>
            </div>
            <div class="grid gap-4 md:grid-cols-2">
                @foreach($valueBlocks as $block)
                    <article class="rounded-3xl border border-[#e8dfc8] bg-[#faf8f5] p-6">
                        <h3 class="font-display text-2xl font-bold text-[#2a2622]">{{ $block['title'] }}</h3>
                        <p class="mt-2 text-[0.9375rem] font-medium leading-relaxed text-[#6b6158]">{{ $block['copy'] }}</p>
                        <ul class="mt-5 space-y-2">
                            @foreach($block['points'] as $point)
                                <li class="flex items-start gap-2 text-sm font-semibold text-[#6b6158]">
                                    <span class="mt-0.5 text-[#d4882a]">●</span>
                                    <span>{{ $point }}</span>
                                </li>
                            @endforeach
                        </ul>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Onboarding journey --}}
    <section class="bg-[#faf8f5] py-[clamp(3rem,8vw,5rem)]">
        <div class="mx-auto max-w-6xl px-5 md:px-10">
            <div class="mb-9 flex flex-col gap-3 md:flex-row md:items-end md:justify-between">
                <div>
                    <p class="text-xs font-bold uppercase tracking-[0.18em] text-[#9a8e7b]">{{ __('pointly.marketing.onboarding.kicker') }}</p>
                    <h2 class="font-display mt-1 text-[clamp(1.75rem,4vw,2.5rem)] font-bold tracking-tight text-[#2a2622]">
                        {{ __('pointly.marketing.onboarding.title') }}
                    </h2>
                </div>
                <p class="max-w-md text-sm font-semibold text-[#6b6158]">
                    {{ __('pointly.marketing.onboarding.subtitle') }}
                </p>
            </div>

            <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
                @foreach($onboardingSteps as $step)
                    <article class="rounded-3xl border border-[#e8dfc8] bg-white p-5">
                        <div class="mb-4 text-2xl">{{ $step['emoji'] }}</div>
                        <h3 class="font-display text-xl font-bold text-[#2a2622]">{{ $step['title'] }}</h3>
                        <p class="mt-2 text-sm font-medium leading-relaxed text-[#6b6158]">{{ $step['copy'] }}</p>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Testimonials --}}
    <section class="overflow-hidden bg-white py-[clamp(2.5rem,7vw,4.5rem)]">
        <div class="mx-auto max-w-4xl">
            <h2 class="font-display mb-6 px-5 text-center text-[clamp(1.625rem,3.5vw,2.5rem)] font-bold tracking-tight text-[#2a2622] md:px-10">
                {{ __('pointly.marketing.testimonials.title') }}
            </h2>
            <div class="pointly-testimonials-row">
                @foreach($testimonials as $t)
                    <div class="pointly-testimonial-card">
                        <p class="mb-4 text-[0.9375rem] font-medium leading-relaxed text-[#2a2622]">"{{ $t['text'] }}"</p>
                        <div class="text-[0.8125rem] font-bold text-[#2a2622]">{{ $t['name'] }}</div>
                        <div class="mt-0.5 text-xs font-semibold text-[#9a8e7b]">{{ $t['role'] }}</div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Pricing --}}
    <section id="pricing" class="overflow-hidden bg-[#faf8f5] py-[clamp(3.75rem,10vw,6.25rem)]">
        <div class="mx-auto max-w-3xl px-5 md:px-10">
            <h2 class="font-display mb-9 text-center text-[clamp(1.75rem,4vw,2.625rem)] font-bold leading-tight tracking-tight text-[#2a2622]">
                {{ __('pointly.marketing.pricing.title') }}
            </h2>

            <div class="mb-5 flex flex-wrap items-center gap-4 rounded-[18px] border border-[#e8dfc8] bg-white p-5 md:p-6">
                <span class="text-[1.75rem] leading-none">🎁</span>
                <div>
                    <p class="text-[0.9375rem] font-bold text-[#2a2622]">{{ __('pointly.marketing.pricing.referral_title') }}</p>
                    <p class="mt-1 text-xs font-semibold text-[#9a8e7b]">{{ __('pointly.marketing.pricing.referral_subtitle') }}</p>
                </div>
            </div>

            <div class="grid gap-4 md:grid-cols-2">
                <div class="pointly-pricing-card">
                    <h3 class="font-display text-2xl font-bold text-[#2a2622]">{{ __('pointly.marketing.pricing.free_title') }}</h3>
                    <p class="mt-1 text-sm font-semibold text-[#9a8e7b]">{{ __('pointly.marketing.pricing.free_subtitle') }}</p>
                    <ul class="mt-6 space-y-3">
                        <li class="pointly-pricing-feature"><span class="check">✓</span> 2 enfants, 5 taches, 3 recompenses</li>
                        <li class="pointly-pricing-feature"><span class="check">✓</span> Series et Doubler surprise quotidien</li>
                        <li class="pointly-pricing-feature"><span class="check">✓</span> Liens enfant, sans app requise</li>
                    </ul>
                </div>

                <div class="pointly-pricing-card pointly-pricing-card--pro">
                    <h3 class="font-display text-2xl font-bold text-[#2a2622]">{{ __('pointly.marketing.pricing.pro_title') }}</h3>
                    <p class="mt-1 text-sm font-semibold text-[#9a8e7b]">{{ __('pointly.marketing.pricing.pro_subtitle') }}</p>
                    <p class="font-display mt-5 text-4xl font-bold text-[#f5a623]">TND <span class="text-lg text-[#6b6158]">a definir</span></p>
                    <ul class="mt-6 space-y-3">
                        <li class="pointly-pricing-feature"><span class="check">✓</span> Tout du plan Gratuit</li>
                        <li class="pointly-pricing-feature"><span class="check">✓</span> Enfants, taches et recompenses illimites</li>
                        <li class="pointly-pricing-feature"><span class="check">✓</span> Emoji personnalise par enfant</li>
                        <li class="pointly-pricing-feature"><span class="check">✓</span> Filtrage des taches par enfant</li>
                        <li class="pointly-pricing-feature"><span class="check">✓</span> Choisir le Doubler : epinglez la tache 2× du jour</li>
                    </ul>
                </div>
            </div>

            <p class="mt-6 text-center text-xs font-semibold text-[#9a8e7b]">
                {{ __('pointly.marketing.pricing.trust') }}
            </p>
        </div>
    </section>

    {{-- CTA --}}
    <section class="bg-white py-[clamp(3rem,8vw,5rem)]">
        <div class="mx-auto max-w-xl px-5 text-center md:px-10">
            <h2 class="font-display text-[clamp(1.75rem,4vw,2.5rem)] font-bold tracking-tight text-[#2a2622]">
                {{ __('pointly.marketing.cta.title') }}
            </h2>
            <p class="mt-4 text-[0.9375rem] font-medium leading-relaxed text-[#6b6158]">
                {{ __('pointly.marketing.cta.subtitle') }}
            </p>
            <a href="{{ route('register') }}" wire:navigate class="pointly-cta-btn mt-7">{{ __('pointly.marketing.hero.cta') }}</a>
            <p class="mt-4 text-xs font-semibold text-[#9a8e7b]">{{ __('pointly.marketing.cta.trust') }}</p>
        </div>
    </section>

    {{-- FAQ --}}
    <section id="faq" class="bg-[#f4eee0] py-[clamp(3rem,8vw,5rem)]">
        <div class="mx-auto max-w-2xl px-5 md:px-10">
            <h2 class="font-display mb-8 text-center text-[clamp(1.75rem,4vw,2.5rem)] font-bold tracking-tight text-[#2a2622]">
                {{ __('pointly.marketing.faq.title') }}
            </h2>
            <div>
                @foreach($faqs as $faq)
                    <details class="pointly-faq-item">
                        <summary>{{ $faq['q'] }}</summary>
                        <p class="pointly-faq-answer">{{ $faq['a'] }}</p>
                    </details>
                @endforeach
            </div>
        </div>
    </section>
</x-layouts.marketing>
