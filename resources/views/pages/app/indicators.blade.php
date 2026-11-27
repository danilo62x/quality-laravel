{{-- Porte de src/pages/app/IndicatorsPage.tsx. --}}
@php
    $crumbs = [
        ['expr' => "\$t('brand')", 'href' => url('/app'), 'icon' => 'shield-check'],
        ['expr' => "\$t('indicators.pageTitle')"],
    ];
@endphp
<x-layout.app :pageTitle="$pageTitle ?? null">
    <div x-data="indicatorsPage()">
        <x-app.page-header title="$t('indicators.pageTitle')" subtitle="$t('indicators.pageSubtitle')" :crumbs="$crumbs" />

        <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
            <x-qu.kpi-card title="$t('indicators.kpiOnTarget')" value="onTarget + '/' + indicators.length" icon="target" accent="'success'" />
            <x-qu.kpi-card title="$t('indicators.kpiOff')" value="off" icon="alert-triangle" accent="off > 0 ? 'error' : 'success'" />
            <x-qu.kpi-card title="$t('indicators.kpiWorsening')" value="worsening" icon="trending-down" accent="'warning'" hint="$t('indicators.kpiWorseningHint')" />
            <x-qu.kpi-card title="$t('indicators.kpiMonth')" value="lastMonth ? $monthLong(lastMonth) : '—'" icon="calendar" accent="'brand'" hint="$t('indicators.kpiMonthHint')" />
        </div>

        <div class="mt-6">
            <x-ui.filter-bar>
                <x-ui.filter-select model="processId" label="$t('ncs.process')">
                    <option value="todos" x-text="$t('common.all')"></option>
                    <template x-for="p in processes" :key="p.id">
                        <option :value="p.id" x-text="p.name"></option>
                    </template>
                </x-ui.filter-select>
                <x-ui.filter-select model="state" label="$t('common.status')">
                    <option value="todos" x-text="$t('common.all')"></option>
                    <template x-for="s in ['na-meta', 'atencao', 'fora']" :key="s">
                        <option :value="s" x-text="$t('indicatorStates.' + s)"></option>
                    </template>
                </x-ui.filter-select>
                <x-ui.filter-select model="direction" label="$t('indicators.direction')">
                    <option value="todos" x-text="$t('common.all')"></option>
                    <option value="maior-melhor" x-text="$t('directions.maior-melhor')"></option>
                    <option value="menor-melhor" x-text="$t('directions.menor-melhor')"></option>
                </x-ui.filter-select>
            </x-ui.filter-bar>
        </div>

        <p class="mb-5 flex items-start gap-2 rounded-xl border border-dashed border-themed p-3 text-xs text-muted">
            <x-icon name="info" :size="14" class="mt-0.5 shrink-0 text-brand-500" />
            <span x-text="$t('indicators.directionRule')"></span>
        </p>

        <template x-if="rows.length === 0">
            <div class="surface-card rounded-2xl border">
                <x-ui.empty-state icon="target" title="$t('indicators.emptyTitle')" description="$t('indicators.emptyDesc')">
                    <button type="button" @click="state = 'todos'; direction = 'todos'; processId = 'todos'"
                        class="inline-flex h-10 items-center gap-2 rounded-lg bg-brand-500 px-4 text-sm font-medium text-white"
                        x-text="$t('common.clearFilters')"></button>
                </x-ui.empty-state>
            </div>
        </template>

        <template x-if="rows.length > 0">
            <div class="grid gap-6 lg:grid-cols-2 2xl:grid-cols-3">
                <template x-for="indicator in rows" :key="indicator.id">
                    <x-qu.indicator-card indicator="indicator" process="$q.processById(processes, indicator.processId)" measure="measuring = indicator" />
                </template>
            </div>
        </template>

        <x-qu.measure-dialog indicator="measuring" close="measuring = null" />
    </div>

    @push('scripts')
        <script>
            function indicatorsPage() {
                return {
                    state: 'todos',
                    direction: 'todos',
                    measuring: null,
                    get indicators() { return $store.qms.indicators; },
                    get processes() { return $store.qms.processes; },
                    get processId() { return $store.filters.processId; },
                    set processId(v) { $store.filters.setProcessId(v); },
                    get rows() {
                        return this.indicators.filter((i) => {
                            if (this.processId !== 'todos' && i.processId !== this.processId) return false;
                            if (this.state !== 'todos' && $q.indicatorState(i) !== this.state) return false;
                            if (this.direction !== 'todos' && i.direction !== this.direction) return false;
                            return true;
                        });
                    },
                    get onTarget() { return $q.onTargetCount(this.indicators); },
                    get worsening() { return this.indicators.filter((i) => $q.indicatorTrend(i).improving === false).length; },
                    get off() { return this.indicators.filter((i) => $q.indicatorState(i) === 'fora').length; },
                    get lastMonth() {
                        const first = this.indicators[0];
                        return first ? first.series[first.series.length - 1]?.month : undefined;
                    },
                };
            }
        </script>
    @endpush
</x-layout.app>
