@props([
    'doc' => 'doc',
    'process' => 'null',
    'now' => 'new Date()',
])
{{-- $doc, $process e $now são expressões Alpine. Ficha do documento: versão
     vigente, quando a próxima revisão vence (conta de
     `lastReviewAt + reviewEveryMonths`, nunca um campo gravado) e o histórico
     das versões substituídas. Porte de components/qu/DocHistory.tsx. --}}
<div class="space-y-5" x-data="{
        get doc() { return {{ $doc }} },
        get process() { return {{ $process }} },
        get now() { return {{ $now }} },
        get approver() { return $q.personById($store.qms.people, this.doc.approverId) },
        get state() { return $q.docReviewState(this.doc, this.now) },
        get left() { return $q.docReviewDays(this.doc, this.now) },
    }">
    <section>
        <div class="flex flex-wrap items-center gap-2">
            <x-qu.doc-status-pill status="doc.status" />
            <x-ui.badge color="'gray'" icon="tag">
                <span x-text="$t('docs.version', { version: doc.version })"></span>
            </x-ui.badge>
            <template x-if="process">
                <x-ui.badge color="'brand'" iconExpr="process.icon"
                    :iconNames="['briefcase', 'sliders', 'truck', 'factory', 'shield-check', 'wrench', 'package', 'users']">
                    <span x-text="process ? process.name : ''"></span>
                </x-ui.badge>
            </template>
        </div>
        <p class="mt-3 text-sm text-body" x-text="doc.summary"></p>
    </section>

    <section class="grid gap-3 sm:grid-cols-2">
        <div class="rounded-xl border border-themed px-3 py-2.5">
            <p class="text-xs text-muted" x-text="$t('docs.approvedAt')"></p>
            <p class="mt-0.5 text-sm font-medium text-heading"
                x-text="doc.approvedAt ? $date(doc.approvedAt) : $t('docs.notApproved')"></p>
            <p class="mt-0.5 text-xs text-muted" x-text="approver ? approver.name : '—'"></p>
        </div>
        <div class="rounded-xl border border-themed px-3 py-2.5">
            <p class="text-xs text-muted" x-text="$t('docs.lastReview')"></p>
            <p class="mt-0.5 text-sm font-medium text-heading" x-text="$date(doc.lastReviewAt)"></p>
            <p class="mt-0.5 text-xs text-muted" x-text="$t('docs.every', { count: doc.reviewEveryMonths })"></p>
        </div>
    </section>

    <section class="rounded-xl border p-4"
        :class="state === 'vencido'
            ? 'border-error-200 bg-error-50/70 dark:border-error-500/30 dark:bg-error-500/10'
            : state === 'a-vencer'
                ? 'border-warning-200 bg-warning-50/70 dark:border-warning-500/30 dark:bg-warning-500/10'
                : 'border-themed'">
        <div class="flex items-start gap-3">
            <span class="mt-0.5 inline-flex shrink-0"
                :class="state === 'vencido' ? 'text-error-500' : state === 'a-vencer' ? 'text-warning-600' : 'text-success-600'">
                <x-ui.icon-dyn expr="state === 'vencido' ? 'alert-triangle' : (state === 'a-vencer' ? 'clock' : 'check-circle')"
                    :names="['alert-triangle', 'clock', 'check-circle']" :size="18" />
            </span>
            <div class="min-w-0 flex-1">
                <div class="flex flex-wrap items-center justify-between gap-2">
                    <p class="text-sm font-medium text-heading" x-text="$t('docs.nextReview')"></p>
                    <x-qu.review-state-pill state="state" />
                </div>
                <p class="mt-1 text-sm text-body" x-text="$date($q.nextReviewAt(doc))"></p>
                <template x-if="doc.status === 'vigente'">
                    <p class="mt-0.5 text-xs text-muted"
                        x-text="left < 0 ? $t('docs.overdueBy', { count: -left }) : $t('docs.dueIn', { count: left })"></p>
                </template>
            </div>
        </div>
    </section>

    <section>
        <h4 class="text-sm font-semibold text-heading" x-text="$t('docs.history')"></h4>
        <template x-if="doc.history.length === 0">
            <p class="mt-2 rounded-xl border border-dashed border-themed px-3 py-4 text-sm text-muted" x-text="$t('docs.noHistory')"></p>
        </template>
        <template x-if="doc.history.length > 0">
            <ol class="mt-3 space-y-3">
                <template x-for="(entry, index) in doc.history" :key="entry.version + index">
                    <li class="flex gap-3">
                        <span class="mt-1 flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-gray-100 text-gray-500 dark:bg-gray-800 dark:text-gray-400">
                            <x-icon name="archive" :size="15" />
                        </span>
                        <div class="min-w-0 flex-1 rounded-xl border border-themed px-3 py-2.5">
                            <div class="flex flex-wrap items-center gap-2">
                                <span class="text-sm font-semibold text-heading" x-text="$t('docs.version', { version: entry.version })"></span>
                                <x-ui.badge color="'error'" variant="soft">
                                    <span x-text="$t('docStatuses.obsoleto')"></span>
                                </x-ui.badge>
                                <span class="text-xs text-muted" x-text="$date(entry.at)"></span>
                            </div>
                            <p class="mt-1 text-xs text-muted" x-text="entry.note"></p>
                        </div>
                    </li>
                </template>
            </ol>
        </template>
    </section>
</div>
