{{-- Porte de src/pages/app/NcListPage.tsx. --}}
@php
    $crumbs = [
        ['expr' => "\$t('brand')", 'href' => url('/app'), 'icon' => 'shield-check'],
        ['expr' => "\$t('ncs.pageTitle')"],
    ];
    $origins = ['auditoria', 'cliente', 'processo', 'fornecedor', 'publico'];
    $severities = ['critica', 'alta', 'media', 'baixa'];
@endphp
<x-layout.app :pageTitle="$pageTitle ?? null">
    <div x-data="ncsPage()">
        <x-app.page-header title="$t('ncs.pageTitle')" subtitle="$t('ncs.pageSubtitle')" :crumbs="$crumbs">
            <x-slot:action>
                <button type="button" @click="dialogOpen = true"
                    class="inline-flex h-11 items-center gap-2 rounded-lg bg-brand-500 px-4 text-sm font-medium text-white transition hover:bg-brand-600">
                    <x-icon name="plus" :size="16" />
                    <span x-text="$t('ncs.open')"></span>
                </button>
            </x-slot:action>
        </x-app.page-header>

        <x-ui.filter-bar search="$store.filters.search" searchPlaceholder="$t('ncs.searchPlaceholder')">
            <x-slot:action>
                <template x-if="$store.filters.activeCount > 0">
                    <button type="button" @click="$store.filters.clear(); page = 1"
                        class="inline-flex h-10 items-center gap-2 rounded-lg border border-themed px-3 text-sm font-medium text-body transition hover:text-heading">
                        <x-icon name="x" :size="14" />
                        <span x-text="$t('common.clearFilters')"></span>
                    </button>
                </template>
            </x-slot:action>

            <x-ui.filter-select model="$store.filters.processId" label="$t('ncs.process')" change="page = 1">
                <option value="todos" x-text="$t('common.all')"></option>
                <template x-for="p in processes" :key="p.id">
                    <option :value="p.id" x-text="p.name"></option>
                </template>
            </x-ui.filter-select>

            <x-ui.filter-select model="$store.filters.origin" label="$t('ncs.origin')" change="page = 1">
                <option value="todos" x-text="$t('common.all')"></option>
                @foreach ($origins as $o)
                    <option value="{{ $o }}" x-text="$t('origins.{{ $o }}')"></option>
                @endforeach
            </x-ui.filter-select>

            <x-ui.filter-select model="$store.filters.severity" label="$t('ncs.severity')" change="page = 1">
                <option value="todos" x-text="$t('common.all')"></option>
                @foreach ($severities as $s)
                    <option value="{{ $s }}" x-text="$t('severities.{{ $s }}')"></option>
                @endforeach
            </x-ui.filter-select>

            <x-ui.filter-select model="$store.filters.status" label="$t('common.status')" change="page = 1">
                <option value="todos" x-text="$t('common.all')"></option>
                <template x-for="s in $q.NC_FLOW" :key="s">
                    <option :value="s" x-text="$t('ncStatuses.' + s)"></option>
                </template>
            </x-ui.filter-select>
        </x-ui.filter-bar>

        <template x-if="rows.length === 0">
            <div class="surface-card rounded-2xl border">
                <x-ui.empty-state icon="search" title="$t('ncs.emptyTitle')" description="$t('ncs.emptyDesc')">
                    <button type="button" @click="$store.filters.clear(); page = 1"
                        class="inline-flex h-10 items-center gap-2 rounded-lg bg-brand-500 px-4 text-sm font-medium text-white"
                        x-text="$t('common.clearFilters')"></button>
                </x-ui.empty-state>
            </div>
        </template>

        <template x-if="rows.length > 0">
            <div>
                <p class="mb-3 text-sm text-muted" x-text="$t('ncs.count', { count: rows.length })"></p>

                <div class="surface-card overflow-hidden rounded-2xl border">
                    <div class="overflow-x-auto">
                        <table class="w-full min-w-[900px] text-left text-sm">
                            <thead>
                                <tr class="border-b border-themed text-xs text-muted uppercase">
                                    <th class="px-5 py-3 font-medium" x-text="$t('ncs.code')"></th>
                                    <th class="px-5 py-3 font-medium" x-text="$t('ncs.process')"></th>
                                    <th class="px-5 py-3 font-medium" x-text="$t('ncs.origin')"></th>
                                    <th class="px-5 py-3 font-medium" x-text="$t('ncs.severity')"></th>
                                    <th class="px-5 py-3 font-medium" x-text="$t('common.status')"></th>
                                    <th class="px-5 py-3 font-medium" x-text="$t('ncs.due')"></th>
                                    <th class="px-5 py-3 font-medium" x-text="$t('ncs.openedBy')"></th>
                                </tr>
                            </thead>
                            <tbody>
                                <template x-for="nc in paged" :key="nc.id">
                                    <tr class="border-b border-themed last:border-0 hover:bg-gray-50 dark:hover:bg-white/5">
                                        <td class="px-5 py-3">
                                            <a :href="'{{ url('/app/nao-conformidades') }}/' + nc.id" class="block min-w-0">
                                                <span class="text-xs font-semibold text-brand-500" x-text="nc.code"></span>
                                                <span class="mt-0.5 block max-w-xs truncate text-sm font-medium text-heading" x-text="nc.title"></span>
                                                <span class="mt-0.5 block max-w-xs truncate text-xs text-muted" x-text="nc.location"></span>
                                            </a>
                                        </td>
                                        <td class="px-5 py-3 text-muted" x-text="process(nc.processId)?.name ?? '—'"></td>
                                        <td class="px-5 py-3"><x-qu.origin-badge origin="nc.origin" /></td>
                                        <td class="px-5 py-3"><x-qu.severity-pill severity="nc.severity" /></td>
                                        <td class="px-5 py-3">
                                            <div class="flex flex-col items-start gap-1.5">
                                                <x-qu.nc-status-pill status="nc.status" />
                                                <template x-if="$q.lateActions(nc, now).length > 0">
                                                    <x-qu.late-badge days="-$q.daysUntil($q.lateActions(nc, now)[0].dueAt, now)" />
                                                </template>
                                            </div>
                                        </td>
                                        <td class="px-5 py-3">
                                            <span class="text-sm" :class="$q.isNcLate(nc, now) ? 'font-medium text-error-500' : 'text-body'" x-text="$date(nc.dueAt)"></span>
                                            <span class="mt-0.5 block text-xs text-muted"
                                                x-text="nc.status === 'encerrada'
                                                    ? $t('ncs.closed')
                                                    : ($q.daysUntil(nc.dueAt, now) < 0
                                                        ? $t('ncs.overdueBy', { count: -$q.daysUntil(nc.dueAt, now) })
                                                        : $t('ncs.dueIn', { count: $q.daysUntil(nc.dueAt, now) }))"></span>
                                        </td>
                                        <td class="px-5 py-3">
                                            <template x-if="nc.anonymous">
                                                <span class="inline-flex items-center gap-1.5 text-sm text-muted">
                                                    <x-icon name="eye-off" :size="14" />
                                                    <span x-text="$t('ncs.anonymous')"></span>
                                                </span>
                                            </template>
                                            <template x-if="!nc.anonymous">
                                                <span class="inline-flex items-center gap-2 text-sm text-body">
                                                    <x-ui.avatar src="$q.ncAuthor(nc, people)?.avatar ?? null" name="$q.ncAuthor(nc, people)?.name ?? ''" size="xs" />
                                                    <span class="max-w-[9rem] truncate" x-text="$q.ncAuthor(nc, people)?.name ?? '—'"></span>
                                                </span>
                                            </template>
                                        </td>
                                    </tr>
                                </template>
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="mt-6">
                    <x-ui.pagination page="page" totalPages="totalPages" change="page = $event" />
                </div>
            </div>
        </template>

        <x-qu.nc-dialog open="dialogOpen" close="dialogOpen = false" />
    </div>

    @push('scripts')
        <script>
            function ncsPage() {
                return {
                    page: 1,
                    dialogOpen: false,
                    now: new Date(),
                    get ncs() { return $store.qms.ncs; },
                    get processes() { return $store.qms.processes; },
                    get people() { return $store.qms.people; },
                    process(id) { return $q.processById(this.processes, id); },
                    get rows() {
                        const f = $store.filters;
                        const term = f.search.trim().toLowerCase();
                        return this.ncs
                            .filter((nc) => {
                                if (f.processId !== 'todos' && nc.processId !== f.processId) return false;
                                if (f.origin !== 'todos' && nc.origin !== f.origin) return false;
                                if (f.severity !== 'todos' && nc.severity !== f.severity) return false;
                                if (f.status !== 'todos' && nc.status !== f.status) return false;
                                if (!term) return true;
                                return (
                                    nc.code.toLowerCase().includes(term) ||
                                    nc.title.toLowerCase().includes(term) ||
                                    nc.location.toLowerCase().includes(term)
                                );
                            })
                            .sort((a, b) => {
                                const late = Number($q.isNcLate(b, this.now)) - Number($q.isNcLate(a, this.now));
                                if (late !== 0) return late;
                                const sev = $q.severityRank(a.severity) - $q.severityRank(b.severity);
                                if (sev !== 0) return sev;
                                return a.openedAt < b.openedAt ? 1 : -1;
                            });
                    },
                    get totalPages() { return Math.max(1, Math.ceil(this.rows.length / 10)); },
                    get safePage() { return Math.min(this.page, this.totalPages); },
                    get paged() {
                        const start = (this.safePage - 1) * 10;
                        return this.rows.slice(start, start + 10);
                    },
                };
            }
        </script>
    @endpush
</x-layout.app>
