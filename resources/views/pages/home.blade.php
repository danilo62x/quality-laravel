{{-- Porte de src/pages/public/HomePage.tsx. --}}
@php
    $steps = [
        ['key' => 'describe', 'icon' => 'edit'],
        ['key' => 'analyse', 'icon' => 'fishbone'],
        ['key' => 'act', 'icon' => 'clipboard-list'],
        ['key' => 'verify', 'icon' => 'shield-check'],
    ];
@endphp
<x-layout.public :pageTitle="$pageTitle ?? null">
    <div x-data="homePage()">
        {{-- Hero — overlay em absolute inset-0, conteúdo em relative. Nunca -z-10. --}}
        <section class="relative overflow-hidden bg-gradient-to-br from-brand-700 via-brand-600 to-brand-800">
            <div class="absolute inset-0" aria-hidden="true">
                <img :src="quImage('planta-usinagem-hero', 1400, 800)" alt="" class="h-full w-full object-cover opacity-25" />
                <div class="absolute inset-0 bg-gradient-to-br from-brand-800/85 via-brand-700/80 to-brand-900/90"></div>
            </div>

            <div class="relative mx-auto max-w-7xl px-4 py-20 sm:px-6 md:py-28 lg:px-8">
                <div class="grid items-center gap-12 lg:grid-cols-2">
                    <div class="min-w-0">
                        <span class="inline-flex items-center gap-2 rounded-full bg-white/15 px-3 py-1 text-xs font-medium text-white">
                            <x-icon name="award" :size="14" />
                            <span x-text="$t('home.hero.badge', { standard: certifications[0]?.standard ?? 'ISO 9001:2015' })"></span>
                        </span>
                        <h1 class="mt-5 text-3xl leading-tight font-bold text-white sm:text-title-md lg:text-title-lg" x-text="$t('home.hero.title')"></h1>
                        <p class="mt-5 max-w-xl text-base text-white/85 sm:text-lg" x-text="$t('home.hero.subtitle')"></p>

                        <div class="mt-8 flex flex-wrap gap-3">
                            <a href="{{ url('/certificacoes') }}"
                                class="inline-flex h-12 items-center gap-2 rounded-lg bg-white px-6 text-sm font-semibold text-brand-600 transition hover:bg-brand-50">
                                <x-icon name="award" :size="18" />
                                <span x-text="$t('home.hero.certifications')"></span>
                            </a>
                            <a href="{{ url('/reportar') }}"
                                class="inline-flex h-12 items-center gap-2 rounded-lg border border-white/40 px-6 text-sm font-semibold text-white transition hover:bg-white/10">
                                <span x-text="$t('home.hero.report')"></span>
                                <x-icon name="arrow-right" :size="18" />
                            </a>
                        </div>

                        <div class="mt-8 flex flex-wrap items-center gap-x-8 gap-y-3 text-sm text-white/85">
                            <span class="inline-flex items-center gap-2">
                                <x-icon name="check-circle" :size="16" />
                                <span x-text="$t('home.hero.point1')"></span>
                            </span>
                            <span class="inline-flex items-center gap-2">
                                <x-icon name="shield-check" :size="16" />
                                <span x-text="$t('home.hero.point2')"></span>
                            </span>
                        </div>
                    </div>

                    <div class="relative min-w-0">
                        <img :src="quImage('inspecao-dimensional', 900, 640)" alt=""
                            class="h-64 w-full rounded-3xl object-cover shadow-theme-xl sm:h-80 lg:h-96" />
                        <div class="surface-card absolute right-4 -bottom-6 left-4 rounded-2xl border p-4 shadow-theme-lg sm:right-auto sm:left-8 sm:w-72">
                            <p class="text-xs text-muted" x-text="$t('home.hero.cardLabel')"></p>
                            <p class="mt-1 text-title-sm font-bold text-heading" x-text="$t('home.hero.cardValue', { closed, total: ncs.length })"></p>
                            <p class="mt-1 text-xs text-muted" x-text="$t('home.hero.cardHint', { count: open })"></p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        {{-- Números do sistema --}}
        <section class="surface-card border-y border-themed">
            <div class="mx-auto max-w-7xl px-4 py-14 pt-16 sm:px-6 lg:px-8">
                <div class="grid gap-8 sm:grid-cols-2 lg:grid-cols-4">
                    <template x-for="item in numbers" :key="item.label">
                        <div class="min-w-0 text-center">
                            <p class="text-title-sm font-bold break-words text-brand-500" x-text="item.value"></p>
                            <p class="mt-1 text-sm text-muted" x-text="item.label"></p>
                        </div>
                    </template>
                </div>
                <p class="mt-8 text-center text-xs text-muted" x-text="$t('home.numbers.hint', { count: monthAudits })"></p>
            </div>
        </section>

        {{-- Política da qualidade --}}
        <section class="mx-auto max-w-7xl px-4 py-16 sm:px-6 lg:px-8">
            <div class="grid items-center gap-10 lg:grid-cols-2">
                <div class="min-w-0">
                    <p class="text-xs font-semibold tracking-wider text-brand-500 uppercase" x-text="$t('home.policy.eyebrow')"></p>
                    <h2 class="mt-1 text-2xl font-bold text-heading sm:text-title-sm" x-text="$t('home.policy.title')"></h2>
                    <p class="mt-4 text-sm text-muted" x-text="$t('home.policy.body')"></p>
                    <div class="mt-5 inline-flex flex-wrap items-center gap-3 rounded-xl border border-themed px-4 py-3 text-sm">
                        <span class="inline-flex items-center gap-1.5 font-medium text-heading">
                            <x-icon name="file-check" :size="16" class="text-brand-500" />
                            <span x-text="$t('home.policy.version', { version: organization.policyVersion })"></span>
                        </span>
                        <span class="text-muted" x-text="$t('home.policy.approved', { date: $date(organization.policyApprovedAt) })"></span>
                    </div>
                    <div class="mt-6">
                        <a href="{{ url('/politica') }}"
                            class="inline-flex h-11 items-center gap-2 rounded-lg bg-brand-500 px-5 text-sm font-medium text-white transition hover:bg-brand-600">
                            <span x-text="$t('home.policy.cta')"></span>
                            <x-icon name="arrow-right" :size="16" />
                        </a>
                    </div>
                </div>

                <div class="grid gap-4 sm:grid-cols-2">
                    <template x-for="p in processes.slice(0, 6)" :key="p.id">
                        <div class="surface-card rounded-2xl border p-4 shadow-theme-sm">
                            <span class="flex h-10 w-10 items-center justify-center rounded-xl" :style="`background-color: ${p.color}1f; color: ${p.color}`">
                                <x-ui.icon-dyn expr="p.icon" :names="['briefcase', 'sliders', 'truck', 'factory', 'shield-check', 'wrench', 'package', 'users']" :size="18" />
                            </span>
                            <h3 class="mt-3 text-sm font-semibold text-heading" x-text="p.name"></h3>
                        </div>
                    </template>
                </div>
            </div>
        </section>

        {{-- Certificações --}}
        <section class="surface-card border-y border-themed">
            <div class="mx-auto max-w-7xl px-4 py-16 sm:px-6 lg:px-8">
                <div class="mx-auto max-w-2xl text-center">
                    <p class="text-xs font-semibold tracking-wider text-brand-500 uppercase" x-text="$t('home.certs.eyebrow')"></p>
                    <h2 class="mt-1 text-2xl font-bold text-heading sm:text-title-sm" x-text="$t('home.certs.title')"></h2>
                    <p class="mt-3 text-sm text-muted" x-text="$t('home.certs.subtitle')"></p>
                </div>

                <div class="mt-10 grid gap-6 md:grid-cols-3">
                    <template x-for="cert in certifications" :key="cert.id">
                        <article class="rounded-2xl border border-themed p-5">
                            <div class="flex items-center gap-3">
                                <span class="flex h-11 w-11 items-center justify-center rounded-xl bg-brand-50 text-brand-500 dark:bg-brand-500/15">
                                    <x-icon name="award" :size="20" />
                                </span>
                                <div class="min-w-0">
                                    <h3 class="truncate text-sm font-semibold text-heading" x-text="cert.standard"></h3>
                                    <p class="truncate text-xs text-muted" x-text="cert.title"></p>
                                </div>
                            </div>
                            <p class="mt-4 line-clamp-3 text-sm text-muted" x-text="cert.scope"></p>
                            <dl class="mt-4 space-y-1 text-xs">
                                <div class="flex justify-between gap-2">
                                    <dt class="text-muted" x-text="$t('certs.body')"></dt>
                                    <dd class="text-right font-medium text-body" x-text="cert.body"></dd>
                                </div>
                                <div class="flex justify-between gap-2">
                                    <dt class="text-muted" x-text="$t('certs.validUntil')"></dt>
                                    <dd class="text-right font-medium text-body" x-text="$date(cert.validUntil)"></dd>
                                </div>
                            </dl>
                            <p class="mt-3 text-xs text-muted" x-text="$t('certs.daysLeft', { count: Math.max($q.daysUntil(cert.validUntil, now), 0) })"></p>
                        </article>
                    </template>
                </div>

                <div class="mt-10 text-center">
                    <a href="{{ url('/certificacoes') }}"
                        class="inline-flex h-11 items-center gap-2 rounded-lg border border-themed px-5 text-sm font-medium text-body transition hover:text-heading">
                        <span x-text="$t('home.certs.cta')"></span>
                        <x-icon name="arrow-right" :size="16" />
                    </a>
                </div>
            </div>
        </section>

        {{-- Como reportar --}}
        <section class="mx-auto max-w-7xl px-4 py-16 sm:px-6 lg:px-8">
            <div class="mx-auto max-w-2xl text-center">
                <p class="text-xs font-semibold tracking-wider text-brand-500 uppercase" x-text="$t('home.report.eyebrow')"></p>
                <h2 class="mt-1 text-2xl font-bold text-heading sm:text-title-sm" x-text="$t('home.report.title')"></h2>
                <p class="mt-3 text-sm text-muted" x-text="$t('home.report.subtitle')"></p>
            </div>

            <div class="mt-10 grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
                @foreach ($steps as $index => $step)
                    <div class="surface-card rounded-2xl border p-5 shadow-theme-sm">
                        <div class="flex items-center gap-3">
                            <span class="flex h-11 w-11 items-center justify-center rounded-xl bg-brand-50 text-brand-500 dark:bg-brand-500/15">
                                <x-icon name="{{ $step['icon'] }}" :size="20" />
                            </span>
                            <span class="text-xs font-semibold text-muted" x-text="$t('home.report.step', { number: {{ $index + 1 }} })"></span>
                        </div>
                        <h3 class="mt-4 text-sm font-semibold text-heading" x-text="$t('home.report.{{ $step['key'] }}.title')"></h3>
                        <p class="mt-1.5 text-sm text-muted" x-text="$t('home.report.{{ $step['key'] }}.desc')"></p>
                    </div>
                @endforeach
            </div>

            <div class="mt-10 flex flex-col items-center gap-4 rounded-2xl border border-brand-200 bg-brand-50/60 p-6 text-center dark:border-brand-500/30 dark:bg-brand-500/10">
                <p class="text-sm text-body" x-text="$t('home.report.anonymous')"></p>
                <a href="{{ url('/reportar') }}"
                    class="inline-flex h-11 items-center gap-2 rounded-lg bg-brand-500 px-5 text-sm font-medium text-white transition hover:bg-brand-600">
                    <x-icon name="alert-circle" :size="16" />
                    <span x-text="$t('home.report.cta')"></span>
                </a>
            </div>
        </section>
    </div>

    @push('scripts')
        <script>
            function homePage() {
                return {
                    now: new Date(),
                    get organization() { return $store.qms.organization; },
                    get certifications() { return $store.qms.certifications; },
                    get processes() { return $store.qms.processes; },
                    get ncs() { return $store.qms.ncs; },
                    get audits() { return $store.qms.audits; },
                    get docs() { return $store.qms.docs; },
                    get indicators() { return $store.qms.indicators; },
                    get numbers() {
                        return [
                            { value: $number(this.processes.length), label: $t('home.numbers.processes') },
                            { value: $number($q.docsByStatus(this.docs, 'vigente').length), label: $t('home.numbers.docs') },
                            { value: $number(this.audits.filter((a) => a.doneAt !== null).length), label: $t('home.numbers.audits') },
                            { value: $q.onTargetCount(this.indicators) + '/' + this.indicators.length, label: $t('home.numbers.indicators') },
                        ];
                    },
                    get closed() { return this.ncs.filter((n) => n.status === 'encerrada').length; },
                    get open() { return $q.openNcs(this.ncs).length; },
                    get monthAudits() { return $q.auditsInMonth(this.audits, this.now).length; },
                };
            }
        </script>
    @endpush
</x-layout.public>
