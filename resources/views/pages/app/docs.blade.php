{{-- Porte de src/pages/app/DocsPage.tsx. --}}
@php
    $crumbs = [
        ['expr' => "\$t('brand')", 'href' => url('/app'), 'icon' => 'shield-check'],
        ['expr' => "\$t('docs.pageTitle')"],
    ];
    $statuses = ['rascunho', 'em-aprovacao', 'vigente', 'obsoleto'];
@endphp
<x-layout.app :pageTitle="$pageTitle ?? null">
    <div x-data="docsPage()">
        <x-app.page-header title="$t('docs.pageTitle')" subtitle="$t('docs.pageSubtitle')" :crumbs="$crumbs" />

        <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
            <x-qu.kpi-card title="$t('docs.kpiTotal')" value="docs.length" icon="file-text" accent="'brand'" />
            <x-qu.kpi-card title="$t('docs.kpiCurrent')" value="$q.docsByStatus(docs, 'vigente').length" icon="file-check" accent="'success'" />
            <x-qu.kpi-card title="$t('docs.kpiPending')" value="$q.docsByStatus(docs, 'em-aprovacao').length" icon="clock" accent="'warning'" />
            <x-qu.kpi-card title="$t('docs.kpiReview')" value="review.length" icon="refresh-cw" accent="overdue > 0 ? 'error' : 'warning'"
                hint="$t('docs.kpiReviewHint', { count: overdue })" />
        </div>

        <div class="mt-6">
            <x-ui.filter-bar search="search" searchPlaceholder="$t('docs.searchPlaceholder')">
                <x-ui.filter-select model="processId" label="$t('ncs.process')">
                    <option value="todos" x-text="$t('common.all')"></option>
                    <template x-for="p in processes" :key="p.id">
                        <option :value="p.id" x-text="p.name"></option>
                    </template>
                </x-ui.filter-select>
                <x-ui.filter-select model="status" label="$t('common.status')">
                    <option value="todos" x-text="$t('common.all')"></option>
                    @foreach ($statuses as $s)
                        <option value="{{ $s }}" x-text="$t('docStatuses.{{ $s }}')"></option>
                    @endforeach
                </x-ui.filter-select>
            </x-ui.filter-bar>
        </div>

        <template x-if="rows.length === 0">
            <div class="surface-card rounded-2xl border">
                <x-ui.empty-state icon="file-text" title="$t('docs.emptyTitle')" description="$t('docs.emptyDesc')">
                    <button type="button" @click="search = ''; status = 'todos'; processId = 'todos'"
                        class="inline-flex h-10 items-center gap-2 rounded-lg bg-brand-500 px-4 text-sm font-medium text-white"
                        x-text="$t('common.clearFilters')"></button>
                </x-ui.empty-state>
            </div>
        </template>

        <template x-if="rows.length > 0">
            <div class="surface-card overflow-hidden rounded-2xl border">
                <div class="overflow-x-auto">
                    <table class="w-full min-w-[880px] text-left text-sm">
                        <thead>
                            <tr class="border-b border-themed text-xs text-muted uppercase">
                                <th class="px-5 py-3 font-medium" x-text="$t('docs.code')"></th>
                                <th class="px-5 py-3 font-medium" x-text="$t('ncs.process')"></th>
                                <th class="px-5 py-3 font-medium" x-text="$t('docs.versionShort')"></th>
                                <th class="px-5 py-3 font-medium" x-text="$t('common.status')"></th>
                                <th class="px-5 py-3 font-medium" x-text="$t('docs.nextReview')"></th>
                                <th class="px-5 py-3 text-right font-medium" x-text="$t('common.actions')"></th>
                            </tr>
                        </thead>
                        <tbody>
                            <template x-for="doc in rows" :key="doc.id">
                                <tr class="border-b border-themed last:border-0 hover:bg-gray-50 dark:hover:bg-white/5">
                                    <td class="px-5 py-3">
                                        <button type="button" @click="selectedId = doc.id" class="block max-w-xs text-left">
                                            <span class="text-xs font-semibold text-brand-500" x-text="doc.code"></span>
                                            <span class="mt-0.5 block truncate text-sm font-medium text-heading" x-text="doc.title"></span>
                                        </button>
                                    </td>
                                    <td class="px-5 py-3 text-muted" x-text="process(doc.processId)?.name ?? '—'"></td>
                                    <td class="px-5 py-3 text-body" x-text="doc.version"></td>
                                    <td class="px-5 py-3"><x-qu.doc-status-pill status="doc.status" /></td>
                                    <td class="px-5 py-3">
                                        <template x-if="doc.status === 'vigente'">
                                            <span>
                                                <span class="text-sm" :class="$q.docReviewState(doc, now) === 'vencido' ? 'font-medium text-error-500' : 'text-body'"
                                                    x-text="$date($q.nextReviewAt(doc))"></span>
                                                <span class="mt-0.5 block text-xs text-muted"
                                                    x-text="$q.docReviewDays(doc, now) < 0
                                                        ? $t('docs.overdueBy', { count: -$q.docReviewDays(doc, now) })
                                                        : $t('docs.dueIn', { count: $q.docReviewDays(doc, now) })"></span>
                                            </span>
                                        </template>
                                        <template x-if="doc.status !== 'vigente'">
                                            <x-qu.review-state-pill state="$q.docReviewState(doc, now)" />
                                        </template>
                                    </td>
                                    <td class="px-5 py-3">
                                        <div class="flex flex-wrap items-center justify-end gap-2">
                                            <template x-if="doc.status === 'rascunho'">
                                                <button type="button" @click="submitDoc(doc)"
                                                    class="focus-ring inline-flex h-9 items-center gap-1.5 rounded-lg border border-themed px-3 text-xs font-medium text-body transition hover:text-heading">
                                                    <x-icon name="send" :size="13" />
                                                    <span x-text="$t('docs.submit')"></span>
                                                </button>
                                            </template>
                                            <template x-if="doc.status !== 'obsoleto'">
                                                <button type="button" @click="approveDoc(doc)" :title="$t('docs.approveHint', { version: $q.bumpVersion(doc.version) })"
                                                    class="focus-ring inline-flex h-9 items-center gap-1.5 rounded-lg bg-brand-500 px-3 text-xs font-medium text-white transition hover:bg-brand-600">
                                                    <x-icon name="check" :size="13" />
                                                    <span x-text="$t('docs.approve')"></span>
                                                </button>
                                            </template>
                                            <template x-if="doc.status === 'vigente'">
                                                <button type="button" @click="reviewDoc(doc)" :title="$t('docs.reviewHint')"
                                                    class="focus-ring inline-flex h-9 items-center gap-1.5 rounded-lg border border-themed px-3 text-xs font-medium text-body transition hover:text-heading">
                                                    <x-icon name="refresh-cw" :size="13" />
                                                    <span x-text="$t('docs.review')"></span>
                                                </button>
                                            </template>
                                            <template x-if="doc.status === 'vigente'">
                                                <button type="button" @click="obsoleteDoc(doc)" :aria-label="$t('docs.obsolete')" :title="$t('docs.obsolete')"
                                                    class="focus-ring flex h-9 w-9 items-center justify-center rounded-lg border border-themed text-muted transition hover:text-error-500">
                                                    <x-icon name="archive" :size="13" />
                                                </button>
                                            </template>
                                            <button type="button" @click="selectedId = doc.id" :aria-label="$t('docs.history')" :title="$t('docs.history')"
                                                class="focus-ring flex h-9 w-9 items-center justify-center rounded-lg border border-themed text-muted transition hover:text-brand-500">
                                                <x-icon name="history" :size="13" />
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            </template>
                        </tbody>
                    </table>
                </div>
            </div>
        </template>

        <x-ui.drawer open="current !== null" close="selectedId = null" title="current?.code ?? ''" subtitle="current?.title ?? ''" width="max-w-lg">
            <template x-if="current">
                <x-qu.doc-history doc="current" process="process(current.processId)" now="now" />
            </template>
        </x-ui.drawer>
    </div>

    @push('scripts')
        <script>
            function docsPage() {
                return {
                    search: '',
                    status: 'todos',
                    selectedId: null,
                    now: new Date(),
                    get docs() { return $store.qms.docs; },
                    get processes() { return $store.qms.processes; },
                    get processId() { return $store.filters.processId; },
                    set processId(v) { $store.filters.setProcessId(v); },
                    process(id) { return $q.processById(this.processes, id); },
                    get rows() {
                        const term = this.search.trim().toLowerCase();
                        return this.docs
                            .filter((d) => {
                                if (this.processId !== 'todos' && d.processId !== this.processId) return false;
                                if (this.status !== 'todos' && d.status !== this.status) return false;
                                if (!term) return true;
                                return d.code.toLowerCase().includes(term) || d.title.toLowerCase().includes(term);
                            })
                            .sort((a, b) => a.code.localeCompare(b.code));
                    },
                    get review() { return $q.docsToReview(this.docs, this.now); },
                    get overdue() { return this.review.filter((d) => $q.docReviewState(d, this.now) === 'vencido').length; },
                    get current() {
                        if (this.selectedId === null) return null;
                        return this.docs.find((d) => d.id === this.selectedId) ?? null;
                    },
                    submitDoc(doc) {
                        $store.qms.submitDoc(doc.id);
                        $store.ui.notifySuccess($t('docs.submitted', { code: doc.code }));
                    },
                    approveDoc(doc) {
                        const version = $q.bumpVersion(doc.version);
                        const result = $store.qms.approveDoc(doc.id, $store.qms.people[0]?.id ?? 1);
                        if (result.ok) $store.ui.notifySuccess($t('docs.approved', { code: doc.code, version }));
                        else $store.ui.notifyError($t('docs.approveError'));
                    },
                    reviewDoc(doc) {
                        $store.qms.reviewDoc(doc.id);
                        $store.ui.notifySuccess($t('docs.reviewed', { code: doc.code }));
                    },
                    obsoleteDoc(doc) {
                        $store.qms.obsoleteDoc(doc.id);
                        $store.ui.notifyWarning($t('docs.obsoleted', { code: doc.code }));
                    },
                };
            }
        </script>
    @endpush
</x-layout.app>
