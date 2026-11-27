@props([
    'indicator' => 'indicator',
    'process' => 'null',
    'measure' => '',
])
{{-- $indicator e $process são expressões Alpine; $measure é o corpo do
     @click do botão "lançar medição" (omitir para escondê-lo). A comparação
     respeita `direction`: refugo e prazo de tratamento melhoram **caindo**,
     então `>=` não serve para todo mundo. A tendência sai dos últimos três
     meses da série. Porte de components/qu/IndicatorCard.tsx. --}}
<article class="surface-card flex flex-col rounded-2xl border border-themed p-5 shadow-theme-sm"
    x-data="{
        chart: null,
        get indicator() { return {{ $indicator }} },
        get process() { return {{ $process }} },
        get value() { return $q.lastValue(this.indicator) },
        get state() { return $q.indicatorState(this.indicator) },
        get trend() { return $q.indicatorTrend(this.indicator) },
        get color() { return ({ 'na-meta': '#12b76a', atencao: '#f79009', fora: '#f04438' })[this.state] || '#465fff' },
        get trendIcon() { return this.trend.direction === 'sobe' ? 'trending-up' : (this.trend.direction === 'desce' ? 'trending-down' : 'minus') },
        get trendTone() { return this.trend.improving === null ? 'text-muted' : (this.trend.improving ? 'text-success-600' : 'text-error-500') },
        options() {
            const indicator = this.indicator;
            return {
                series: [{ name: indicator.name, data: indicator.series.map((p) => p.value) }],
                chart: { type: 'area', height: 170, fontFamily: 'Outfit, sans-serif', toolbar: { show: false }, background: 'transparent' },
                colors: [this.color],
                theme: { mode: $store.ui.darkMode ? 'dark' : 'light' },
                dataLabels: { enabled: false },
                stroke: { curve: 'smooth', width: 2 },
                grid: { borderColor: $store.ui.darkMode ? '#1d2939' : '#e4e7ec', strokeDashArray: 4 },
                xaxis: {
                    categories: indicator.series.map((p) => $monthLabel(p.month)),
                    labels: { style: { fontSize: '11px' } },
                    axisBorder: { show: false },
                    axisTicks: { show: false },
                },
                yaxis: { labels: { formatter: (v) => String(Math.round(v * 10) / 10) } },
                fill: { type: 'gradient', gradient: { opacityFrom: 0.35, opacityTo: 0.02 } },
                annotations: {
                    yaxis: [{
                        y: indicator.goal,
                        borderColor: '#98a2b3',
                        strokeDashArray: 4,
                        label: {
                            text: $t('indicators.goalShort', { value: $iv(indicator.goal, indicator.unit) }),
                            style: { background: '#667085', color: '#fff', fontSize: '10px' },
                        },
                    }],
                },
                tooltip: { theme: $store.ui.darkMode ? 'dark' : 'light' },
            };
        },
        render() {
            const el = this.$refs.chart;
            if (!el) return;
            if (this.chart) { this.chart.destroy(); this.chart = null; }
            this.chart = new ApexCharts(el, this.options());
            this.chart.render();
        },
        init() {
            this.$nextTick(() => this.render());
            Alpine.effect(() => {
                JSON.stringify(this.indicator.series);
                this.indicator.goal;
                $store.ui.darkMode;
                $store.ui.lang;
                this.$nextTick(() => this.render());
            });
        },
    }">
    <div class="flex flex-wrap items-start justify-between gap-3">
        <div class="min-w-0">
            <h3 class="text-sm font-semibold text-heading" x-text="indicator.name"></h3>
            <template x-if="process">
                <p class="mt-0.5 flex items-center gap-1.5 text-xs text-muted">
                    <x-ui.icon-dyn expr="process.icon"
                        :names="['briefcase', 'sliders', 'truck', 'factory', 'shield-check', 'wrench', 'package', 'users']" :size="12" />
                    <span x-text="process.name"></span>
                </p>
            </template>
        </div>
        <template x-if="state">
            <x-qu.indicator-state-pill state="state" />
        </template>
    </div>

    <div class="mt-4 flex flex-wrap items-end gap-x-6 gap-y-2">
        <div>
            <p class="text-xs text-muted" x-text="$t('indicators.current')"></p>
            <p class="text-title-sm font-bold text-heading" x-text="value === null ? '—' : $iv(value, indicator.unit)"></p>
        </div>
        <div>
            <p class="text-xs text-muted" x-text="$t('indicators.goal')"></p>
            <p class="text-lg font-semibold text-body" x-text="$iv(indicator.goal, indicator.unit)"></p>
        </div>
        <div class="ml-auto text-right">
            <p class="text-xs text-muted" x-text="$t('indicators.trend', { count: trend.months })"></p>
            <p class="inline-flex items-center gap-1 text-sm font-medium" :class="trendTone">
                <x-ui.icon-dyn expr="trendIcon" :names="['trending-up', 'trending-down', 'minus']" :size="14" :strokeWidth="2.2" />
                <span x-text="trend.direction === 'estavel' ? $t('indicators.stable') : $iv(Math.abs(trend.delta), indicator.unit)"></span>
            </p>
        </div>
    </div>

    <p class="mt-2 text-xs text-muted"
        x-text="trend.improving === null ? $t('indicators.trendFlat') : (trend.improving ? $t('indicators.trendGood') : $t('indicators.trendBad'))"></p>

    <div class="mt-3">
        <x-qu.direction-badge direction="indicator.direction" />
    </div>

    <div class="-mx-2 mt-2">
        <div x-ref="chart" class="min-h-[170px] w-full"></div>
    </div>

    @if ($measure)
        <button type="button" @click="{{ $measure }}"
            class="focus-ring mt-auto inline-flex h-9 items-center justify-center gap-1.5 rounded-lg border border-themed px-3 text-xs font-medium text-body transition hover:text-heading">
            <x-icon name="plus-circle" :size="14" />
            <span x-text="$t('indicators.measure')"></span>
        </button>
    @endif
</article>
