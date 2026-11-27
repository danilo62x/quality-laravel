{{-- Porte de src/pages/app/AuditsPage.tsx. --}}
@php
    $crumbs = [
        ['expr' => "\$t('brand')", 'href' => url('/app'), 'icon' => 'shield-check'],
        ['expr' => "\$t('audits.pageTitle')"],
    ];
@endphp
<x-layout.app :pageTitle="$pageTitle ?? null">
    <div x-data="auditsPage()">
        <x-app.page-header title="$t('audits.pageTitle')" subtitle="$t('audits.pageSubtitle')" :crumbs="$crumbs" />

        <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
            <x-qu.kpi-card title="$t('audits.planned')" value="audits.length" icon="calendar" accent="'brand'" />
            <x-qu.kpi-card title="$t('audits.done')" value="done" icon="clipboard-check" accent="'success'" />
            <x-qu.kpi-card title="$t('audits.overdue')" value="overdue" icon="alert-triangle" accent="overdue > 0 ? 'error' : 'success'" />
            <x-qu.kpi-card title="$t('audits.findings')" value="findings" icon="alert-circle" accent="'warning'" hint="$t('audits.findingsHint')" />
        </div>

        <div class="mt-6 grid gap-6 xl:grid-cols-3">
            <section class="min-w-0 space-y-3 xl:col-span-1">
                <h2 class="text-sm font-semibold text-heading" x-text="$t('audits.programme')"></h2>
                <template x-for="audit in ordered" :key="audit.id">
                    <button type="button" @click="selectedId = audit.id"
                        class="surface-card w-full rounded-2xl border p-4 text-left transition"
                        :class="selectedId === audit.id ? 'border-brand-500 shadow-theme-sm' : 'border-themed hover:border-brand-300'">
                        <div class="flex flex-wrap items-center justify-between gap-2">
                            <span class="text-xs font-semibold text-brand-500" x-text="audit.code"></span>
                            <x-qu.audit-state-pill state="$q.auditState(audit, now)" />
                        </div>
                        <p class="mt-2 line-clamp-2 text-sm font-medium text-heading" x-text="audit.scope"></p>
                        <p class="mt-1.5 flex flex-wrap items-center gap-x-3 gap-y-1 text-xs text-muted">
                            <span class="inline-flex items-center gap-1">
                                <x-icon name="book" :size="12" />
                                <span x-text="audit.standard"></span>
                            </span>
                            <span class="inline-flex items-center gap-1">
                                <x-icon name="calendar" :size="12" />
                                <span x-text="$date(audit.doneAt ?? audit.plannedFor)"></span>
                            </span>
                        </p>
                        <div class="mt-3 h-1.5 w-full overflow-hidden rounded-full bg-gray-100 dark:bg-gray-800">
                            <span class="block h-full rounded-full" :class="audit.doneAt ? 'bg-success-500' : 'bg-brand-500'"
                                :style="`width: ${Math.round($q.auditProgress(audit) * 100)}%`"></span>
                        </div>
                        <p class="mt-1.5 flex flex-wrap items-center justify-between gap-2 text-xs text-muted">
                            <span x-text="$t('audits.progress', { done: audit.items.length - $q.auditTally(audit).pendente, total: audit.items.length })"></span>
                            <template x-if="$q.auditTally(audit).naoConforme > 0">
                                <span class="font-medium text-error-500" x-text="$t('audits.ncCount', { count: $q.auditTally(audit).naoConforme })"></span>
                            </template>
                        </p>
                    </button>
                </template>
            </section>

            <section class="min-w-0 xl:col-span-2">
                <template x-if="!selected">
                    <div class="surface-card rounded-2xl border">
                        <x-ui.empty-state icon="clipboard-check" title="$t('audits.emptyTitle')" description="$t('audits.emptyDesc')" />
                    </div>
                </template>
                <template x-if="selected">
                    <div class="surface-card rounded-2xl border">
                        <header class="border-b border-themed p-5">
                            <div class="flex flex-wrap items-start justify-between gap-3">
                                <div class="min-w-0">
                                    <div class="flex flex-wrap items-center gap-2">
                                        <h2 class="text-lg font-semibold text-heading" x-text="selected.code"></h2>
                                        <x-qu.audit-state-pill state="$q.auditState(selected, now)" />
                                    </div>
                                    <p class="mt-1.5 text-sm text-muted" x-text="selected.scope"></p>
                                </div>

                                <template x-if="selected.doneAt === null">
                                    <button type="button" @click="complete()" :disabled="!$q.auditComplete(selected)"
                                        :title="$q.auditComplete(selected) ? null : $t('audits.blockedHint')"
                                        class="inline-flex h-10 shrink-0 items-center gap-2 rounded-lg bg-success-500 px-4 text-sm font-medium text-white transition hover:bg-success-600 disabled:cursor-not-allowed disabled:opacity-50">
                                        <x-icon name="check" :size="16" />
                                        <span x-text="$t('audits.complete')"></span>
                                    </button>
                                </template>
                                <template x-if="selected.doneAt !== null">
                                    <button type="button" @click="reopen()"
                                        class="inline-flex h-10 shrink-0 items-center gap-2 rounded-lg border border-themed px-4 text-sm font-medium text-body transition hover:text-heading">
                                        <x-icon name="refresh-cw" :size="16" />
                                        <span x-text="$t('audits.reopen')"></span>
                                    </button>
                                </template>
                            </div>

                            <dl class="mt-4 grid gap-3 sm:grid-cols-2 lg:grid-cols-4">
                                <div class="rounded-xl border border-themed px-3 py-2">
                                    <dt class="text-xs text-muted" x-text="$t('audits.standard')"></dt>
                                    <dd class="mt-0.5 text-sm font-medium text-heading" x-text="selected.standard"></dd>
                                </div>
                                <div class="rounded-xl border border-themed px-3 py-2">
                                    <dt class="text-xs text-muted" x-text="$t('audits.auditor')"></dt>
                                    <dd class="mt-0.5 inline-flex items-center gap-2 text-sm font-medium text-heading">
                                        <x-ui.avatar src="auditor?.avatar ?? null" name="auditor?.name ?? ''" size="xs" />
                                        <span class="truncate" x-text="auditor?.name ?? '—'"></span>
                                    </dd>
                                </div>
                                <div class="rounded-xl border border-themed px-3 py-2">
                                    <dt class="text-xs text-muted" x-text="selected.doneAt ? $t('audits.doneAt') : $t('audits.plannedFor')"></dt>
                                    <dd class="mt-0.5 text-sm font-medium text-heading" x-text="$date(selected.doneAt ?? selected.plannedFor)"></dd>
                                    <template x-if="selected.doneAt === null">
                                        <dd class="mt-0.5 text-xs text-muted"
                                            x-text="$q.daysUntil(selected.plannedFor, now) < 0
                                                ? $t('audits.lateBy', { count: -$q.daysUntil(selected.plannedFor, now) })
                                                : $t('audits.inDays', { count: $q.daysUntil(selected.plannedFor, now) })"></dd>
                                    </template>
                                </div>
                                <div class="rounded-xl border border-themed px-3 py-2">
                                    <dt class="text-xs text-muted" x-text="$t('audits.processes')"></dt>
                                    <dd class="mt-0.5 flex flex-wrap gap-1">
                                        <template x-for="pid in selected.processIds" :key="pid">
                                            <span class="text-sm font-medium text-heading" x-text="$q.processById($store.qms.processes, pid)?.name ?? '—'"></span>
                                        </template>
                                    </dd>
                                </div>
                            </dl>

                            <p class="mt-4 flex items-start gap-2 rounded-xl border border-dashed border-themed p-3 text-xs text-muted">
                                <x-icon name="info" :size="14" class="mt-0.5 shrink-0 text-brand-500" />
                                <span x-text="$t('audits.ncRule')"></span>
                            </p>
                        </header>

                        <div class="p-5">
                            <div class="mb-4 flex flex-wrap items-center gap-x-5 gap-y-2 text-xs">
                                <span class="text-success-600" x-text="$t('audits.tallyConforme', { count: $q.auditTally(selected).conforme })"></span>
                                <span class="text-error-500" x-text="$t('audits.tallyNao', { count: $q.auditTally(selected).naoConforme })"></span>
                                <span class="text-warning-600" x-text="$t('audits.tallyObs', { count: $q.auditTally(selected).observacao })"></span>
                                <span class="text-muted" x-text="$t('audits.tallyNa', { count: $q.auditTally(selected).na })"></span>
                                <span class="text-muted" x-text="$t('audits.tallyPendente', { count: $q.auditTally(selected).pendente })"></span>
                            </div>

                            <x-qu.audit-checklist audit="selected" readOnly="selected.doneAt !== null" />

                            <template x-if="$q.ncsOfAudit($store.qms.ncs, selected.id).length > 0">
                                <p class="mt-5 text-xs text-muted" x-text="$t('audits.linkedNcs', { count: $q.ncsOfAudit($store.qms.ncs, selected.id).length })"></p>
                            </template>
                        </div>
                    </div>
                </template>
            </section>
        </div>
    </div>

    @push('scripts')
        <script>
            function auditsPage() {
                return {
                    selectedId: null,
                    now: new Date(),
                    get audits() { return $store.qms.audits; },
                    get ordered() {
                        return [...this.audits].sort((a, b) => {
                            const aDone = a.doneAt !== null ? 1 : 0;
                            const bDone = b.doneAt !== null ? 1 : 0;
                            if (aDone !== bDone) return aDone - bDone;
                            return a.plannedFor < b.plannedFor ? -1 : 1;
                        });
                    },
                    get selected() {
                        return this.audits.find((a) => a.id === this.selectedId) ?? this.ordered[0] ?? null;
                    },
                    get auditor() {
                        return this.selected ? $q.personById($store.qms.people, this.selected.auditorId) : null;
                    },
                    get done() { return this.audits.filter((a) => a.doneAt !== null).length; },
                    get overdue() { return this.audits.filter((a) => $q.auditState(a, this.now) === 'atrasada').length; },
                    get findings() { return this.audits.reduce((sum, a) => sum + $q.auditTally(a).naoConforme, 0); },
                    init() {
                        this.selectedId = this.ordered[0]?.id ?? null;
                    },
                    complete() {
                        if (!this.selected) return;
                        const result = $store.qms.completeAudit(this.selected.id);
                        if (result.ok) $store.ui.notifySuccess($t('audits.completed', { code: this.selected.code }));
                        else if (result.reason === 'pendingItems') $store.ui.notifyError($t('audits.blockedPending', { count: result.pending }));
                    },
                    reopen() {
                        if (!this.selected) return;
                        $store.qms.reopenAudit(this.selected.id);
                        $store.ui.notifyWarning($t('audits.reopened'));
                    },
                };
            }
        </script>
    @endpush
</x-layout.app>
