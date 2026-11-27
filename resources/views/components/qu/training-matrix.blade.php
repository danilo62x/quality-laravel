@props([
    'roles' => '$store.qms.roles',
    'trainings' => '$store.qms.trainings',
    'people' => '$store.qms.people',
    'now' => 'new Date()',
])
{{-- $roles, $trainings, $people e $now são expressões Alpine. Matriz cargo ×
     treinamento: a tabela é larga de propósito, ela rola dentro do próprio
     contêiner, sem empurrar a página no celular. Porte de
     components/qu/TrainingMatrix.tsx. --}}
<div class="surface-card overflow-hidden rounded-2xl border border-themed"
    x-data="{
        get roles() { return {{ $roles }} },
        get trainings() { return {{ $trainings }} },
        get people() { return {{ $people }} },
        get now() { return {{ $now }} },
        headcount(roleId) { return $q.peopleOfRole(this.people, roleId).length; },
        cell(training, roleId) { return $q.matrixCell(this.people, training, roleId, this.now); },
        cellLabel(state) { return state ? $t('trainingStates.' + state) : ''; },
    }">
    <div class="overflow-x-auto">
        <table class="w-full min-w-[720px] border-collapse text-left text-sm">
            <thead>
                <tr class="border-b border-themed">
                    <th class="sticky left-0 z-10 px-4 py-3 text-xs font-semibold text-muted uppercase" style="background-color: var(--tx-card-bg)"
                        x-text="$t('trainings.role')"></th>
                    <template x-for="training in trainings" :key="training.id">
                        <th class="px-3 py-3 align-bottom">
                            <span class="block max-w-[7.5rem] text-xs leading-tight font-medium text-muted" x-text="training.name"></span>
                            <span class="mt-1 block text-[11px] text-muted opacity-70" x-text="$t('trainings.validity', { count: training.validMonths })"></span>
                        </th>
                    </template>
                </tr>
            </thead>
            <tbody>
                <template x-for="role in roles" :key="role.id">
                    <tr class="border-b border-themed last:border-0">
                        <th scope="row" class="sticky left-0 z-10 px-4 py-3 text-left align-top" style="background-color: var(--tx-card-bg)">
                            <span class="block text-sm font-medium text-heading" x-text="role.name"></span>
                            <span class="mt-0.5 block text-xs text-muted" x-text="$t('trainings.headcount', { count: headcount(role.id) })"></span>
                        </th>
                        <template x-for="training in trainings" :key="training.id">
                            <td class="px-3 py-3 align-middle" :class="cell(training, role.id).required ? 'text-center' : 'text-center'">
                                <template x-if="!cell(training, role.id).required">
                                    <span class="text-xs text-muted opacity-50" :title="$t('trainings.notRequired')">—</span>
                                </template>
                                <template x-if="cell(training, role.id).required">
                                    <button type="button"
                                        class="flex w-full flex-col items-center gap-0.5 rounded-lg px-2 py-2 text-xs font-medium transition"
                                        :class="$q.TRAINING_CELL_CLASS[$q.cellState(cell(training, role.id))]"
                                        :title="cellLabel($q.cellState(cell(training, role.id))) + ' · ' + $t('trainings.cellTitle', { ok: cell(training, role.id).emDia, warn: cell(training, role.id).aVencer, late: cell(training, role.id).vencido, missing: cell(training, role.id).pendente })">
                                        <span class="flex items-center gap-1">
                                            <x-ui.icon-dyn :expr="'$q.TRAINING_ICON[$q.cellState(cell(training, role.id))]'"
                                                :names="['check-circle', 'clock', 'alert-triangle', 'minus']" :size="12" :strokeWidth="2.2" />
                                            <span x-text="cell(training, role.id).emDia + '/' + cell(training, role.id).total"></span>
                                        </span>
                                        <template x-if="cell(training, role.id).vencido > 0 || cell(training, role.id).pendente > 0">
                                            <span class="text-[10px] opacity-80"
                                                x-text="cell(training, role.id).vencido > 0
                                                    ? $t('trainings.expiredShort', { count: cell(training, role.id).vencido })
                                                    : $t('trainings.missingShort', { count: cell(training, role.id).pendente })"></span>
                                        </template>
                                    </button>
                                </template>
                            </td>
                        </template>
                    </tr>
                </template>
            </tbody>
        </table>
    </div>

    <div class="flex flex-wrap items-center gap-x-5 gap-y-2 border-t border-themed px-4 py-3 text-xs text-muted">
        <span class="font-medium text-body" x-text="$t('trainings.legend')"></span>
        <template x-for="state in ['em-dia', 'a-vencer', 'vencido', 'pendente']" :key="state">
            <span class="inline-flex items-center gap-1.5">
                <span class="flex h-5 w-5 items-center justify-center rounded" :class="$q.TRAINING_CELL_CLASS[state]">
                    <x-ui.icon-dyn expr="$q.TRAINING_ICON[state]" :names="['check-circle', 'clock', 'alert-triangle', 'minus']" :size="11" :strokeWidth="2.2" />
                </span>
                <span x-text="$t('trainingStates.' + state)"></span>
            </span>
        </template>
    </div>
</div>
