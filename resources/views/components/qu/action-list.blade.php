@props([
    'nc' => 'nc',
    'people' => '$store.qms.people',
    'now' => 'new Date()',
    'add' => '',
    'complete' => '',
])
{{-- $nc, $people e $now são expressões Alpine. $add é o corpo do @click do
     botão "nova ação"; $complete recebe a ação em `action`. Plano de ação: o
     atraso é derivado do prazo com a data de hoje — nenhum campo `atrasada` é
     gravado em lugar nenhum. Porte de components/qu/ActionList.tsx. --}}
<div x-data="{
        get nc() { return {{ $nc }} },
        get people() { return {{ $people }} },
        get now() { return {{ $now }} },
        owner(id) { return $q.personById(this.people, id); },
    }">
    <template x-if="nc.actions.length === 0">
        <div class="surface-card rounded-2xl border border-themed">
            <x-ui.empty-state icon="clipboard-list" title="$t('actions.emptyTitle')" description="$t('actions.emptyDesc')">
                <button type="button" @click="{{ $add }}"
                    class="inline-flex h-10 items-center gap-2 rounded-lg bg-brand-500 px-4 text-sm font-medium text-white transition hover:bg-brand-600">
                    <x-icon name="plus" :size="16" />
                    <span x-text="$t('actions.add')"></span>
                </button>
            </x-ui.empty-state>
        </div>
    </template>

    <template x-if="nc.actions.length > 0">
        <div class="space-y-4">
            <div class="flex flex-wrap items-center justify-between gap-3">
                <p class="text-sm text-muted">
                    <span x-text="$t('actions.summary', { count: nc.actions.filter((a) => a.doneAt !== null).length })"></span>
                    <span> · </span>
                    <span x-text="$t('actions.total', { count: nc.actions.length })"></span>
                </p>
                <button type="button" @click="{{ $add }}"
                    class="inline-flex h-10 items-center gap-2 rounded-lg bg-brand-500 px-4 text-sm font-medium text-white transition hover:bg-brand-600">
                    <x-icon name="plus" :size="16" />
                    <span x-text="$t('actions.add')"></span>
                </button>
            </div>

            <ul class="space-y-3">
                <template x-for="action in nc.actions" :key="action.id">
                    <li class="surface-card rounded-2xl border p-4"
                        :class="$q.isActionLate(action, now) ? 'border-error-200 dark:border-error-500/30' : 'border-themed'">
                        <div class="flex flex-wrap items-start justify-between gap-3">
                            <div class="flex min-w-0 flex-1 items-start gap-3">
                                <span class="mt-0.5 flex h-9 w-9 shrink-0 items-center justify-center rounded-xl"
                                    :class="action.doneAt !== null
                                        ? 'bg-success-50 text-success-600 dark:bg-success-500/15'
                                        : $q.isActionLate(action, now)
                                            ? 'bg-error-50 text-error-500 dark:bg-error-500/15'
                                            : 'bg-brand-50 text-brand-500 dark:bg-brand-500/15'">
                                    <x-ui.icon-dyn
                                        expr="action.doneAt !== null ? 'check-circle' : ($q.isActionLate(action, now) ? 'alert-triangle' : 'clock')"
                                        :names="['check-circle', 'alert-triangle', 'clock']" :size="18" />
                                </span>
                                <div class="min-w-0">
                                    <div class="flex flex-wrap items-center gap-2">
                                        <x-qu.action-kind-badge kind="action.kind" />
                                        <template x-if="$q.isActionLate(action, now)">
                                            <x-qu.late-badge days="$q.actionLateDays(action, now)" />
                                        </template>
                                    </div>
                                    <p class="mt-2 text-sm" :class="action.doneAt !== null ? 'text-muted line-through' : 'font-medium text-heading'"
                                        x-text="action.what"></p>
                                    <div class="mt-2 flex flex-wrap items-center gap-x-4 gap-y-1 text-xs text-muted">
                                        <span class="inline-flex items-center gap-1.5">
                                            <x-ui.avatar src="owner(action.ownerId)?.avatar ?? null" name="owner(action.ownerId)?.name ?? ''" size="xs" />
                                            <span x-text="owner(action.ownerId)?.name ?? '—'"></span>
                                        </span>
                                        <span class="inline-flex items-center gap-1.5">
                                            <x-icon name="calendar" :size="13" />
                                            <span x-text="$t('actions.dueOn', { date: $date(action.dueAt) })"></span>
                                        </span>
                                        <template x-if="action.doneAt !== null">
                                            <span class="inline-flex items-center gap-1.5 text-success-600">
                                                <x-icon name="check" :size="13" />
                                                <span x-text="$t('actions.doneOn', { date: $date(action.doneAt) })"></span>
                                            </span>
                                        </template>
                                        <template x-if="action.doneAt === null && !$q.isActionLate(action, now)">
                                            <span class="inline-flex items-center gap-1.5">
                                                <x-icon name="clock" :size="13" />
                                                <span
                                                    x-text="$q.daysUntil(action.dueAt, now) === 0 ? $t('actions.dueToday') : $t('actions.daysLeft', { count: $q.daysUntil(action.dueAt, now) })"></span>
                                            </span>
                                        </template>
                                    </div>
                                    <template x-if="action.doneAt !== null && action.evidence">
                                        <p class="mt-2 rounded-lg border border-dashed border-themed px-3 py-2 text-xs text-muted">
                                            <span class="font-medium text-body" x-text="$t('actions.evidence') + ': '"></span>
                                            <span x-text="action.evidence"></span>
                                        </p>
                                    </template>
                                </div>
                            </div>

                            <div class="flex shrink-0 items-center gap-2">
                                <template x-if="action.doneAt !== null">
                                    <button type="button" @click="$store.qms.reopenAction(nc.id, action.id); $store.ui.notifyWarning($t('actions.reopened'))"
                                        class="focus-ring inline-flex h-9 items-center gap-1.5 rounded-lg border border-themed px-3 text-xs font-medium text-body transition hover:text-heading">
                                        <x-icon name="refresh-cw" :size="14" />
                                        <span x-text="$t('actions.reopen')"></span>
                                    </button>
                                </template>
                                <template x-if="action.doneAt === null">
                                    <button type="button" @click="{{ $complete }}"
                                        class="focus-ring inline-flex h-9 items-center gap-1.5 rounded-lg bg-success-500 px-3 text-xs font-medium text-white transition hover:bg-success-600">
                                        <x-icon name="check" :size="14" />
                                        <span x-text="$t('actions.complete')"></span>
                                    </button>
                                </template>
                                <button type="button" @click="$store.qms.removeAction(nc.id, action.id); $store.ui.notifyWarning($t('actions.removed'))"
                                    :aria-label="$t('common.delete')"
                                    class="focus-ring flex h-9 w-9 items-center justify-center rounded-lg border border-themed text-muted transition hover:text-error-500">
                                    <x-icon name="trash" :size="14" />
                                </button>
                            </div>
                        </div>
                    </li>
                </template>
            </ul>
        </div>
    </template>
</div>
