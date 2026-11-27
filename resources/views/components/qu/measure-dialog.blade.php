@props([
    'indicator' => 'null',
    'close' => '',
])
{{-- $indicator é uma expressão Alpine (pode ser `null`); $close é o corpo do
     @click de fechar. Lançar medição do mês: a prévia já mostra de que lado
     da meta o valor cai — quem decide é o `direction` do indicador, não um
     `>=` fixo. Porte de components/qu/MeasureDialog.tsx. --}}
<div x-data="{
        month: $q.monthKeyOf(new Date().toISOString()),
        value: '',
        touched: false,
        get parsed() { return Number(String(this.value).replace(',', '.')) },
        get invalid() { return String(this.value).trim() === '' || Number.isNaN(this.parsed) },
        get preview() {
            const ind = {{ $indicator }};
            if (!ind || this.invalid) return null;
            return $q.indicatorStateOf(ind.direction, ind.goal, this.parsed);
        },
        submit() {
            this.touched = true;
            const ind = {{ $indicator }};
            if (this.invalid || !ind) return;
            $store.qms.addMeasure(ind.id, this.month, this.parsed);
            $store.ui.notifySuccess($t('indicators.measured', { name: ind.name, value: $iv(this.parsed, ind.unit) }));
            {{ $close }};
        },
    }"
    x-effect="const ind = {{ $indicator }}; month = $q.monthKeyOf(new Date().toISOString()); value = ind ? String(ind.series[ind.series.length - 1]?.value ?? '') : ''; touched = false;">
    <x-ui.modal open="({{ $indicator }}) !== null" :close="$close" title="$t('indicators.measureTitle')"
        subtitle="({{ $indicator }})?.name ?? ''">
        <x-slot:footer>
            <button type="button" @click="{{ $close }}"
                class="focus-ring rounded-lg border border-themed px-4 py-2 text-sm font-medium text-body"
                x-text="$t('common.cancel')"></button>
            <button type="button" @click="submit()"
                class="focus-ring rounded-lg bg-brand-500 px-4 py-2 text-sm font-medium text-white hover:bg-brand-600"
                x-text="$t('common.save')"></button>
        </x-slot:footer>

        <template x-if="({{ $indicator }}) !== null">
            <div class="space-y-4" x-data="{ get indicator() { return {{ $indicator }} } }">
                <div class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <label class="mb-1.5 block text-sm font-medium text-heading" for="measure-month" x-text="$t('indicators.month')"></label>
                        <input id="measure-month" type="month" x-model="month"
                            class="focus-ring w-full rounded-lg border border-themed bg-transparent px-3.5 py-2.5 text-sm text-body" />
                    </div>
                    <div>
                        <label class="mb-1.5 block text-sm font-medium text-heading" for="measure-value"
                            x-text="$t('indicators.value', { unit: indicator.unit })"></label>
                        <input id="measure-value" type="text" inputmode="decimal" x-model="value"
                            class="focus-ring w-full rounded-lg border bg-transparent px-3.5 py-2.5 text-sm text-body"
                            :class="touched && invalid ? 'border-error-500' : 'border-themed'" />
                        <template x-if="touched && invalid">
                            <p class="mt-1 text-xs text-error-500" x-text="$t('validation.number')"></p>
                        </template>
                    </div>
                </div>

                <div class="rounded-xl border border-themed p-4">
                    <p class="text-xs text-muted"
                        x-text="$t('indicators.goalWithDirection', { goal: $iv(indicator.goal, indicator.unit), direction: $t('directions.' + indicator.direction) })"></p>
                    <template x-if="preview">
                        <p class="mt-2 inline-flex items-center gap-2 text-sm font-medium"
                            :class="preview === 'na-meta' ? 'text-success-600' : (preview === 'atencao' ? 'text-warning-600' : 'text-error-500')">
                            <x-ui.icon-dyn expr="preview === 'na-meta' ? 'check-circle' : (preview === 'atencao' ? 'clock' : 'alert-triangle')"
                                :names="['check-circle', 'clock', 'alert-triangle']" :size="16" />
                            <span x-text="$t('indicators.preview', { state: $t('indicatorStates.' + preview) })"></span>
                        </p>
                    </template>
                </div>
            </div>
        </template>
    </x-ui.modal>
</div>
