{{-- Porte de src/pages/app/DashboardPage.tsx.

     Os quatro KPIs, o gráfico de NCs por processo e o gráfico por situação
     saem das MESMAS consultas derivadas ($q.openNcs, $q.ncsByProcess,
     $q.countByStatus): nenhuma das leituras pode divergir da outra. --}}
@php
    $crumbs = [
        ['expr' => "\$t('brand')", 'href' => url('/app'), 'icon' => 'shield-check'],
        ['expr' => "\$t('dashboard.title')"],
    ];
@endphp
<x-layout.app :pageTitle="$pageTitle ?? null">
    <div x-data="dashboardPage()">
        <x-app.page-header title="$t('dashboard.title')" subtitle="$t('dashboard.subtitle')" :crumbs="$crumbs" />

        <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
            <x-qu.kpi-card title="$t('dashboard.openNcs')" value="open.length" icon="alert-triangle" accent="'error'"
                hint="$t('dashboard.openNcsHint', { count: ncs.length })" />
            <x-qu.kpi-card title="$t('dashboard.lateActions')" value="late" icon="clock" accent="late > 0 ? 'warning' : 'success'"
                hint="$t('dashboard.lateActionsHint')" />
            <x-qu.kpi-card title="$t('dashboard.monthAudits')" value="monthAudits.length" icon="clipboard-check" accent="'brand'"
                hint="$t('dashboard.monthAuditsHint', { count: audits.filter((a) => a.doneAt === null).length })" />
            <x-qu.kpi-card title="$t('dashboard.onTarget')" value="targetPct + '%'" icon="target" accent="targetPct >= 70 ? 'success' : 'warning'"
                hint="$t('dashboard.onTargetHint', { hit: onTarget, total: indicators.length })" />
        </div>

        <div class="mt-6 grid gap-6 xl:grid-cols-3">
            <section class="surface-card min-w-0 rounded-2xl border p-5 xl:col-span-2">
                <div class="flex flex-wrap items-center justify-between gap-2">
                    <div>
                        <h2 class="text-base font-semibold text-heading" x-text="$t('dashboard.byProcess')"></h2>
                        <p class="mt-0.5 text-xs text-muted" x-text="$t('dashboard.byProcessHint')"></p>
                    </div>
                    <a href="{{ url('/app/nao-conformidades') }}" class="text-sm font-medium text-brand-500 hover:text-brand-600"
                        x-text="$t('common.viewAll')"></a>
                </div>
                <div class="-mx-2 mt-4">
                    <div x-ref="processChart" class="min-h-[340px] w-full"></div>
                </div>
            </section>

            <section class="surface-card min-w-0 rounded-2xl border p-5">
                <h2 class="text-base font-semibold text-heading" x-text="$t('dashboard.byStatus')"></h2>
                <p class="mt-0.5 text-xs text-muted" x-text="$t('dashboard.byStatusHint')"></p>
                <div class="-mx-2 mt-4">
                    <div x-ref="statusChart" class="min-h-[320px] w-full"></div>
                </div>
            </section>
        </div>

        <div class="mt-6 grid gap-6 xl:grid-cols-2">
            <section class="surface-card min-w-0 rounded-2xl border">
                <div class="flex flex-wrap items-center justify-between gap-2 border-b border-themed px-5 py-4">
                    <h2 class="text-base font-semibold text-heading" x-text="$t('dashboard.upcoming')"></h2>
                    <span class="text-xs text-muted" x-text="$t('dashboard.upcomingHint')"></span>
                </div>
                <template x-if="upcoming.length === 0">
                    <x-ui.empty-state icon="check-circle" title="$t('dashboard.noActions')" description="$t('dashboard.noActionsDesc')" />
                </template>
                <template x-if="upcoming.length > 0">
                    <ul class="divide-y divide-themed">
                        <template x-for="row in upcoming" :key="row.action.id">
                            <li>
                                <a :href="'{{ url('/app/nao-conformidades') }}/' + row.nc.id"
                                    class="flex items-start gap-3 px-5 py-3.5 transition hover:bg-gray-50 dark:hover:bg-white/5">
                                    <span class="mt-0.5 flex h-9 w-9 shrink-0 items-center justify-center rounded-xl"
                                        :class="row.late ? 'bg-error-50 text-error-500 dark:bg-error-500/15' : 'bg-brand-50 text-brand-500 dark:bg-brand-500/15'">
                                        <x-ui.icon-dyn expr="row.late ? 'alert-triangle' : 'clock'" :names="['alert-triangle', 'clock']" :size="18" />
                                    </span>
                                    <div class="min-w-0 flex-1">
                                        <p class="truncate text-sm font-medium text-heading" x-text="row.action.what"></p>
                                        <p class="mt-0.5 flex flex-wrap items-center gap-x-3 gap-y-1 text-xs text-muted">
                                            <span class="font-semibold text-brand-500" x-text="row.nc.code"></span>
                                            <span class="inline-flex items-center gap-1.5">
                                                <x-ui.avatar src="owner(row.action.ownerId)?.avatar ?? null" name="owner(row.action.ownerId)?.name ?? ''" size="xs" />
                                                <span x-text="owner(row.action.ownerId)?.name ?? '—'"></span>
                                            </span>
                                            <span x-text="$date(row.action.dueAt)"></span>
                                        </p>
                                    </div>
                                    <span class="shrink-0 text-xs font-medium" :class="row.late ? 'text-error-500' : 'text-muted'"
                                        x-text="row.late
                                            ? $t('actions.lateBy', { count: -row.daysLeft })
                                            : (row.daysLeft === 0 ? $t('actions.dueToday') : $t('actions.daysLeft', { count: row.daysLeft }))"></span>
                                </a>
                            </li>
                        </template>
                    </ul>
                </template>
            </section>

            <section class="surface-card min-w-0 rounded-2xl border">
                <div class="flex flex-wrap items-center justify-between gap-2 border-b border-themed px-5 py-4">
                    <h2 class="text-base font-semibold text-heading" x-text="$t('dashboard.toReview')"></h2>
                    <a href="{{ url('/app/documentos') }}" class="text-sm font-medium text-brand-500 hover:text-brand-600"
                        x-text="$t('common.viewAll')"></a>
                </div>
                <template x-if="review.length === 0">
                    <x-ui.empty-state icon="file-check" title="$t('dashboard.noReview')" description="$t('dashboard.noReviewDesc')" />
                </template>
                <template x-if="review.length > 0">
                    <ul class="divide-y divide-themed">
                        <template x-for="doc in review" :key="doc.id">
                            <li class="flex items-start gap-3 px-5 py-3.5">
                                <span class="mt-0.5 flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-warning-50 text-warning-600 dark:bg-warning-500/15">
                                    <x-icon name="file-text" :size="18" />
                                </span>
                                <div class="min-w-0 flex-1">
                                    <p class="truncate text-sm font-medium text-heading">
                                        <span class="text-brand-500" x-text="doc.code"></span> · <span x-text="doc.title"></span>
                                    </p>
                                    <p class="mt-0.5 text-xs text-muted"
                                        x-text="$q.docReviewDays(doc, now) < 0
                                            ? $t('docs.overdueBy', { count: -$q.docReviewDays(doc, now) })
                                            : $t('docs.dueIn', { count: $q.docReviewDays(doc, now) })"></p>
                                </div>
                                <x-qu.review-state-pill state="$q.docReviewState(doc, now)" />
                            </li>
                        </template>
                    </ul>
                </template>
            </section>
        </div>

        <div class="mt-6 grid gap-6 xl:grid-cols-2">
            <section class="surface-card min-w-0 rounded-2xl border">
                <div class="flex flex-wrap items-center justify-between gap-2 border-b border-themed px-5 py-4">
                    <h2 class="text-base font-semibold text-heading" x-text="$t('dashboard.recentNcs')"></h2>
                    <a href="{{ url('/app/nao-conformidades') }}" class="text-sm font-medium text-brand-500 hover:text-brand-600"
                        x-text="$t('common.viewAll')"></a>
                </div>
                <ul class="divide-y divide-themed">
                    <template x-for="nc in recentOpen" :key="nc.id">
                        <li>
                            <a :href="'{{ url('/app/nao-conformidades') }}/' + nc.id"
                                class="flex flex-wrap items-center gap-3 px-5 py-3.5 transition hover:bg-gray-50 dark:hover:bg-white/5">
                                <div class="min-w-0 flex-1">
                                    <p class="truncate text-sm font-medium text-heading" x-text="nc.title"></p>
                                    <p class="mt-0.5 text-xs text-muted">
                                        <span class="font-semibold text-brand-500" x-text="nc.code"></span> ·
                                        <span x-text="(process(nc.processId)?.name ?? '—') + ' · ' + $date(nc.openedAt)"></span>
                                    </p>
                                </div>
                                <x-qu.severity-pill severity="nc.severity" />
                                <x-qu.nc-status-pill status="nc.status" />
                            </a>
                        </li>
                    </template>
                </ul>
            </section>

            <section class="surface-card min-w-0 rounded-2xl border">
                <div class="flex flex-wrap items-center justify-between gap-2 border-b border-themed px-5 py-4">
                    <h2 class="text-base font-semibold text-heading" x-text="$t('dashboard.nextAudits')"></h2>
                    <a href="{{ url('/app/auditorias') }}" class="text-sm font-medium text-brand-500 hover:text-brand-600"
                        x-text="$t('common.viewAll')"></a>
                </div>
                <template x-if="nextAudits.length === 0">
                    <x-ui.empty-state icon="clipboard-check" title="$t('dashboard.noAudits')" description="$t('dashboard.noAuditsDesc')" />
                </template>
                <template x-if="nextAudits.length > 0">
                    <ul class="divide-y divide-themed">
                        <template x-for="audit in nextAudits" :key="audit.id">
                            <li class="flex items-start gap-3 px-5 py-3.5">
                                <span class="mt-0.5 flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-brand-50 text-brand-500 dark:bg-brand-500/15">
                                    <x-icon name="calendar" :size="18" />
                                </span>
                                <div class="min-w-0 flex-1">
                                    <p class="truncate text-sm font-medium text-heading">
                                        <span class="text-brand-500" x-text="audit.code"></span> · <span x-text="audit.standard"></span>
                                    </p>
                                    <p class="mt-0.5 truncate text-xs text-muted" x-text="audit.scope"></p>
                                </div>
                                <span class="shrink-0 text-xs text-muted" x-text="$date(audit.plannedFor)"></span>
                            </li>
                        </template>
                    </ul>
                </template>
            </section>
        </div>
    </div>

    @push('scripts')
        <script>
            function dashboardPage() {
                return {
                    processChart: null,
                    statusChart: null,
                    now: new Date(),
                    get ncs() { return $store.qms.ncs; },
                    get audits() { return $store.qms.audits; },
                    get docs() { return $store.qms.docs; },
                    get indicators() { return $store.qms.indicators; },
                    get processes() { return $store.qms.processes; },
                    get people() { return $store.qms.people; },
                    get open() { return $q.openNcs(this.ncs); },
                    get late() { return $q.lateActionCount(this.ncs, this.now); },
                    get monthAudits() { return $q.auditsInMonth(this.audits, this.now); },
                    get onTarget() { return $q.onTargetCount(this.indicators); },
                    get targetPct() { return this.indicators.length === 0 ? 0 : Math.round((this.onTarget / this.indicators.length) * 100); },
                    get byProcess() { return $q.ncsByProcess(this.ncs, this.processes); },
                    get byStatus() { return $q.countByStatus(this.ncs); },
                    get upcoming() { return $q.pendingActions(this.ncs, this.now).slice(0, 6); },
                    get review() { return $q.docsToReview(this.docs, this.now).slice(0, 5); },
                    get nextAudits() { return $q.auditsPlannedAhead(this.audits, this.now).slice(0, 3); },
                    get recentOpen() {
                        return [...this.open].sort((a, b) => (a.openedAt < b.openedAt ? 1 : -1)).slice(0, 5);
                    },
                    process(id) { return $q.processById(this.processes, id); },
                    owner(id) { return $q.personById(this.people, id); },

                    renderProcessChart() {
                        const el = this.$refs.processChart;
                        if (!el) return;
                        if (this.processChart) { this.processChart.destroy(); this.processChart = null; }
                        const rows = this.byProcess;
                        this.processChart = new ApexCharts(el, {
                            chart: { type: 'bar', stacked: true, height: 340, fontFamily: 'Outfit, sans-serif', toolbar: { show: false }, background: 'transparent' },
                            theme: { mode: $store.ui.darkMode ? 'dark' : 'light' },
                            plotOptions: { bar: { horizontal: true, borderRadius: 4, barHeight: '60%' } },
                            colors: ['#f04438', '#12b76a'],
                            series: [
                                { name: $t('dashboard.seriesOpen'), data: rows.map((r) => r.open) },
                                { name: $t('dashboard.seriesClosed'), data: rows.map((r) => r.total - r.open) },
                            ],
                            xaxis: {
                                categories: rows.map((r) => this.process(r.processId)?.name ?? '—'),
                                axisBorder: { show: false },
                                axisTicks: { show: false },
                            },
                            grid: { borderColor: $store.ui.darkMode ? '#1d2939' : '#e4e7ec', strokeDashArray: 4 },
                            legend: { show: true, position: 'top', horizontalAlign: 'left' },
                            dataLabels: { enabled: false },
                        });
                        this.processChart.render();
                    },
                    renderStatusChart() {
                        const el = this.$refs.statusChart;
                        if (!el) return;
                        if (this.statusChart) { this.statusChart.destroy(); this.statusChart = null; }
                        const colors = { aberta: '#f04438', 'em-analise': '#f79009', 'em-acao': '#465fff', 'aguardando-eficacia': '#98a2b3', encerrada: '#12b76a' };
                        this.statusChart = new ApexCharts(el, {
                            chart: { type: 'donut', height: 320, fontFamily: 'Outfit, sans-serif', toolbar: { show: false }, background: 'transparent' },
                            theme: { mode: $store.ui.darkMode ? 'dark' : 'light' },
                            series: $q.NC_FLOW.map((s) => this.byStatus[s]),
                            labels: $q.NC_FLOW.map((s) => $t('ncStatuses.' + s)),
                            colors: $q.NC_FLOW.map((s) => colors[s]),
                            legend: { show: true, position: 'bottom' },
                            plotOptions: { pie: { donut: { size: '68%' } } },
                            dataLabels: { enabled: false },
                        });
                        this.statusChart.render();
                    },
                    init() {
                        this.$nextTick(() => { this.renderProcessChart(); this.renderStatusChart(); });
                        Alpine.effect(() => {
                            JSON.stringify(this.ncs.map((n) => n.status));
                            $store.ui.darkMode;
                            $store.ui.lang;
                            this.$nextTick(() => { this.renderProcessChart(); this.renderStatusChart(); });
                        });
                    },
                };
            }
        </script>
    @endpush
</x-layout.app>
