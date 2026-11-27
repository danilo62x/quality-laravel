{{-- Porte de src/pages/public/PolicyPage.tsx. --}}
<x-layout.public :pageTitle="$pageTitle ?? null">
    <div class="mx-auto max-w-4xl px-4 py-12 sm:px-6 lg:px-8" x-data="policyPage()">
        <header>
            <p class="text-xs font-semibold tracking-wider text-brand-500 uppercase" x-text="$t('policy.eyebrow')"></p>
            <h1 class="mt-1 text-3xl font-bold text-heading sm:text-title-md" x-text="$t('policy.pageTitle')"></h1>
            <p class="mt-4 text-base text-muted" x-text="$t('policy.intro')"></p>
        </header>

        {{-- Cabeçalho de documento controlado: versão, aprovação e revisão. --}}
        <section class="surface-card mt-8 rounded-2xl border p-5">
            <div class="flex flex-wrap items-center gap-3">
                <x-ui.badge color="'brand'" icon="file-check">
                    <span x-text="policyDoc?.code ?? 'POL-01'"></span>
                </x-ui.badge>
                <x-ui.badge color="'gray'" icon="tag">
                    <span x-text="$t('docs.version', { version: organization.policyVersion })"></span>
                </x-ui.badge>
                <x-ui.badge color="'success'" :dot="true">
                    <span x-text="$t('docStatuses.vigente')"></span>
                </x-ui.badge>
            </div>
            <dl class="mt-4 grid gap-4 sm:grid-cols-3">
                <div>
                    <dt class="text-xs text-muted" x-text="$t('policy.approvedAt')"></dt>
                    <dd class="mt-0.5 text-sm font-medium text-heading" x-text="$date(organization.policyApprovedAt)"></dd>
                </div>
                <div>
                    <dt class="text-xs text-muted" x-text="$t('policy.approvedBy')"></dt>
                    <dd class="mt-0.5 text-sm font-medium text-heading" x-text="lead?.name ?? '—'"></dd>
                </div>
                <div>
                    <dt class="text-xs text-muted" x-text="$t('policy.unit')"></dt>
                    <dd class="mt-0.5 text-sm font-medium text-heading" x-text="organization.unit"></dd>
                </div>
            </dl>
        </section>

        <section class="mt-10">
            <h2 class="text-lg font-semibold text-heading" x-text="$t('policy.statementTitle')"></h2>
            <blockquote class="mt-4 rounded-2xl border-l-4 border-brand-500 bg-brand-50/60 p-5 text-base leading-relaxed text-body dark:bg-brand-500/10"
                x-text="$t('policy.statement', { organization: organization.name })"></blockquote>
        </section>

        <section class="mt-10">
            <h2 class="text-lg font-semibold text-heading" x-text="$t('policy.guidelinesTitle')"></h2>
            <p class="mt-2 text-sm text-muted" x-text="$t('policy.guidelinesIntro')"></p>
            <ol class="mt-5 space-y-4">
                <template x-for="(g, index) in guidelines" :key="g.title">
                    <li class="surface-card flex gap-4 rounded-2xl border p-5">
                        <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-brand-500 text-sm font-bold text-white" x-text="index + 1"></span>
                        <div class="min-w-0">
                            <h3 class="text-sm font-semibold text-heading" x-text="g.title"></h3>
                            <p class="mt-1 text-sm text-muted" x-text="g.text"></p>
                        </div>
                    </li>
                </template>
            </ol>
        </section>

        <section class="mt-10">
            <h2 class="text-lg font-semibold text-heading" x-text="$t('policy.objectivesTitle')"></h2>
            <p class="mt-2 text-sm text-muted" x-text="$t('policy.objectivesIntro')"></p>
            <div class="mt-5 overflow-x-auto">
                <table class="w-full min-w-[560px] text-left text-sm">
                    <thead>
                        <tr class="border-b border-themed text-xs text-muted uppercase">
                            <th class="py-2 pr-4 font-medium" x-text="$t('policy.objective')"></th>
                            <th class="py-2 pr-4 font-medium" x-text="$t('policy.process')"></th>
                            <th class="py-2 pr-4 font-medium" x-text="$t('indicators.goal')"></th>
                            <th class="py-2 font-medium" x-text="$t('common.status')"></th>
                        </tr>
                    </thead>
                    <tbody>
                        <template x-for="indicator in indicators.slice(0, 8)" :key="indicator.id">
                            <tr class="border-b border-themed last:border-0">
                                <td class="py-2.5 pr-4 text-body" x-text="indicator.name"></td>
                                <td class="py-2.5 pr-4 text-muted" x-text="$q.processById(processes, indicator.processId)?.name ?? '—'"></td>
                                <td class="py-2.5 pr-4 text-body">
                                    <span x-text="$iv(indicator.goal, indicator.unit)"></span>
                                    <span class="ml-1 text-xs text-muted" x-text="'(' + $t('directions.' + indicator.direction) + ')'"></span>
                                </td>
                                <td class="py-2.5">
                                    <template x-if="$q.lastValue(indicator) !== null">
                                        <x-ui.badge :color="'$q.INDICATOR_COLOR[$q.indicatorState(indicator)]'" :dot="true">
                                            <span x-text="$iv($q.lastValue(indicator), indicator.unit)"></span>
                                        </x-ui.badge>
                                    </template>
                                </td>
                            </tr>
                        </template>
                    </tbody>
                </table>
            </div>
        </section>

        <section class="surface-card mt-10 flex flex-col items-start gap-4 rounded-2xl border p-6 sm:flex-row sm:items-center">
            <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-brand-50 text-brand-500 dark:bg-brand-500/15">
                <x-icon name="alert-circle" :size="22" />
            </span>
            <div class="min-w-0 flex-1">
                <h2 class="text-sm font-semibold text-heading" x-text="$t('policy.reportTitle')"></h2>
                <p class="mt-1 text-sm text-muted" x-text="$t('policy.reportDesc')"></p>
            </div>
            <a href="{{ url('/reportar') }}"
                class="inline-flex h-11 shrink-0 items-center gap-2 rounded-lg bg-brand-500 px-5 text-sm font-medium text-white transition hover:bg-brand-600">
                <span x-text="$t('nav.report')"></span>
                <x-icon name="arrow-right" :size="16" />
            </a>
        </section>
    </div>

    @push('scripts')
        <script>
            function policyPage() {
                return {
                    get organization() { return $store.qms.organization; },
                    get people() { return $store.qms.people; },
                    get docs() { return $store.qms.docs; },
                    get indicators() { return $store.qms.indicators; },
                    get processes() { return $store.qms.processes; },
                    get guidelines() { return QU.policyGuidelines || []; },
                    get lead() { return $q.personById(this.people, this.organization.qualityLeadId); },
                    get policyDoc() { return this.docs.find((d) => d.code === 'POL-01'); },
                };
            }
        </script>
    @endpush
</x-layout.public>
