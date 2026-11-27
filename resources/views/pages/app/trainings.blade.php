{{-- Porte de src/pages/app/TrainingsPage.tsx. --}}
@php
    $crumbs = [
        ['expr' => "\$t('brand')", 'href' => url('/app'), 'icon' => 'shield-check'],
        ['expr' => "\$t('trainings.pageTitle')"],
    ];
@endphp
<x-layout.app :pageTitle="$pageTitle ?? null">
    <div x-data="trainingsPage()">
        <x-app.page-header title="$t('trainings.pageTitle')" subtitle="$t('trainings.pageSubtitle')" :crumbs="$crumbs" />

        <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
            <x-qu.kpi-card title="$t('trainingStates.em-dia')" value="tally.emDia" icon="check-circle" accent="'success'" />
            <x-qu.kpi-card title="$t('trainingStates.a-vencer')" value="tally.aVencer" icon="clock" accent="'warning'" />
            <x-qu.kpi-card title="$t('trainingStates.vencido')" value="tally.vencido" icon="alert-triangle" accent="tally.vencido > 0 ? 'error' : 'success'" />
            <x-qu.kpi-card title="$t('trainingStates.pendente')" value="tally.pendente" icon="user-x" accent="'brand'" hint="$t('trainings.pendingHint')" />
        </div>

        <section class="mt-6">
            <div class="mb-3 flex flex-wrap items-center justify-between gap-2">
                <div>
                    <h2 class="text-base font-semibold text-heading" x-text="$t('trainings.matrixTitle')"></h2>
                    <p class="mt-0.5 text-xs text-muted" x-text="$t('trainings.matrixHint')"></p>
                </div>
                <span class="text-xs text-muted" x-text="$t('trainings.scrollHint')"></span>
            </div>
            <x-qu.training-matrix />
        </section>

        <section class="mt-8">
            <div class="mb-4 flex flex-wrap items-end justify-between gap-3">
                <div>
                    <h2 class="text-base font-semibold text-heading" x-text="$t('trainings.listTitle')"></h2>
                    <p class="mt-0.5 text-xs text-muted" x-text="$t('trainings.listHint')"></p>
                </div>
                <div class="flex flex-wrap items-center gap-3">
                    <x-ui.filter-select model="roleFilter" label="$t('trainings.role')">
                        <option value="todos" x-text="$t('common.all')"></option>
                        <template x-for="r in roles" :key="r.id">
                            <option :value="r.id" x-text="r.name"></option>
                        </template>
                    </x-ui.filter-select>
                    <x-ui.filter-select model="focus" label="$t('common.status')">
                        <option value="todos" x-text="$t('common.all')"></option>
                        <template x-for="s in ['vencido', 'pendente', 'a-vencer', 'em-dia']" :key="s">
                            <option :value="s" x-text="$t('trainingStates.' + s)"></option>
                        </template>
                    </x-ui.filter-select>
                </div>
            </div>

            <template x-if="rows.length === 0">
                <div class="surface-card rounded-2xl border">
                    <x-ui.empty-state icon="graduation" title="$t('trainings.emptyTitle')" description="$t('trainings.emptyDesc')">
                        <button type="button" @click="focus = 'todos'; roleFilter = 'todos'"
                            class="inline-flex h-10 items-center gap-2 rounded-lg bg-brand-500 px-4 text-sm font-medium text-white"
                            x-text="$t('common.clearFilters')"></button>
                    </x-ui.empty-state>
                </div>
            </template>

            <template x-if="rows.length > 0">
                <div class="surface-card overflow-hidden rounded-2xl border">
                    <div class="overflow-x-auto">
                        <table class="w-full min-w-[820px] text-left text-sm">
                            <thead>
                                <tr class="border-b border-themed text-xs text-muted uppercase">
                                    <th class="px-5 py-3 font-medium" x-text="$t('trainings.person')"></th>
                                    <th class="px-5 py-3 font-medium" x-text="$t('trainings.training')"></th>
                                    <th class="px-5 py-3 font-medium" x-text="$t('trainings.doneAt')"></th>
                                    <th class="px-5 py-3 font-medium" x-text="$t('trainings.expiresAt')"></th>
                                    <th class="px-5 py-3 font-medium" x-text="$t('common.status')"></th>
                                    <th class="px-5 py-3 text-right font-medium" x-text="$t('common.actions')"></th>
                                </tr>
                            </thead>
                            <tbody>
                                <template x-for="row in rows.slice(0, 40)" :key="row.personId + '-' + row.trainingId">
                                    <tr class="border-b border-themed last:border-0 hover:bg-gray-50 dark:hover:bg-white/5">
                                        <td class="px-5 py-3">
                                            <span class="flex items-center gap-2.5">
                                                <x-ui.avatar src="person(row.personId)?.avatar ?? null" name="person(row.personId)?.name ?? ''" size="sm" />
                                                <span class="min-w-0">
                                                    <span class="block truncate text-sm font-medium text-heading" x-text="person(row.personId)?.name"></span>
                                                    <span class="block truncate text-xs text-muted" x-text="$q.roleById(roles, person(row.personId)?.roleId)?.name ?? '—'"></span>
                                                </span>
                                            </span>
                                        </td>
                                        <td class="px-5 py-3">
                                            <span class="block max-w-xs text-sm text-body" x-text="training(row.trainingId)?.name"></span>
                                            <span class="mt-0.5 block text-xs text-muted" x-text="$t('trainings.validity', { count: training(row.trainingId)?.validMonths })"></span>
                                        </td>
                                        <td class="px-5 py-3 text-muted" x-text="row.doneAt ? $date(row.doneAt) : '—'"></td>
                                        <td class="px-5 py-3 text-muted" x-text="row.expiresAt ? $date(row.expiresAt) : '—'"></td>
                                        <td class="px-5 py-3"><x-qu.training-state-pill state="row.state" /></td>
                                        <td class="px-5 py-3 text-right">
                                            <button type="button" @click="register(row)"
                                                class="focus-ring inline-flex h-9 items-center gap-1.5 rounded-lg border border-themed px-3 text-xs font-medium text-body transition hover:text-heading">
                                                <x-icon name="graduation" :size="13" />
                                                <span x-text="row.state === 'pendente' ? $t('trainings.register') : $t('trainings.renew')"></span>
                                            </button>
                                        </td>
                                    </tr>
                                </template>
                            </tbody>
                        </table>
                    </div>
                    <template x-if="rows.length > 40">
                        <p class="border-t border-themed px-5 py-3 text-xs text-muted" x-text="$t('trainings.moreRows', { count: rows.length - 40 })"></p>
                    </template>
                </div>
            </template>
        </section>
    </div>

    @push('scripts')
        <script>
            function trainingsPage() {
                return {
                    focus: 'vencido',
                    roleFilter: 'todos',
                    now: new Date(),
                    get people() { return $store.qms.people; },
                    get roles() { return $store.qms.roles; },
                    get trainings() { return $store.qms.trainings; },
                    person(id) { return $q.personById(this.people, id); },
                    training(id) { return $q.trainingById(this.trainings, id); },
                    get tally() { return $q.trainingTally(this.people, this.trainings, this.now); },
                    get rows() {
                        const order = { vencido: 0, pendente: 1, 'a-vencer': 2, 'em-dia': 3 };
                        const out = [];
                        for (const row of $q.personTrainingRows(this.people, this.trainings, this.now)) {
                            if (this.roleFilter !== 'todos' && row.person.roleId !== this.roleFilter) continue;
                            for (const cell of row.cells) {
                                if (this.focus !== 'todos' && cell.state !== this.focus) continue;
                                out.push({
                                    personId: row.person.id,
                                    trainingId: cell.trainingId,
                                    state: cell.state,
                                    expiresAt: cell.expiresAt,
                                    doneAt: cell.doneAt,
                                });
                            }
                        }
                        return out.sort((a, b) => order[a.state] - order[b.state] || (a.expiresAt ?? '').localeCompare(b.expiresAt ?? ''));
                    },
                    register(row) {
                        const person = this.person(row.personId);
                        const training = this.training(row.trainingId);
                        if (!person || !training) return;
                        $store.qms.registerTraining(person.id, training.id, new Date().toISOString());
                        $store.ui.notifySuccess($t('trainings.registered', { name: person.name }));
                    },
                };
            }
        </script>
    @endpush
</x-layout.app>
