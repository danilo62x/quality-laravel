@props([
    'ncId' => 'null',
    'action' => 'null',
    'close' => '',
])
{{-- $ncId e $action são expressões Alpine ($action pode ser `null`); $close é
     o corpo do @click de fechar. Concluir a ação exige dizer com que
     evidência ela fechou. Porte de CompleteActionDialog. --}}
<div x-data="{
        evidence: '',
        touched: false,
        get invalid() { return this.evidence.trim().length < 5 },
        submit() {
            this.touched = true;
            if (this.invalid) return;
            const a = {{ $action }};
            if (!a) return;
            $store.qms.completeAction({{ $ncId }}, a.id, this.evidence.trim());
            $store.ui.notifySuccess($t('actions.completed'));
            {{ $close }};
        },
    }"
    x-effect="const a = {{ $action }}; evidence = a?.evidence ?? ''; touched = false;">
    <x-ui.modal open="({{ $action }}) !== null" :close="$close" title="$t('actions.completeTitle')" subtitle="({{ $action }})?.what ?? ''">
        <x-slot:footer>
            <button type="button" @click="{{ $close }}"
                class="focus-ring rounded-lg border border-themed px-4 py-2 text-sm font-medium text-body"
                x-text="$t('common.cancel')"></button>
            <button type="button" @click="submit()"
                class="focus-ring rounded-lg bg-success-500 px-4 py-2 text-sm font-medium text-white hover:bg-success-600"
                x-text="$t('actions.complete')"></button>
        </x-slot:footer>

        <label class="mb-1.5 block text-sm font-medium text-heading" for="action-evidence" x-text="$t('actions.evidence')"></label>
        <textarea id="action-evidence" rows="3" x-model="evidence" :placeholder="$t('actions.evidencePlaceholder')"
            class="focus-ring w-full rounded-lg border bg-transparent px-3.5 py-2.5 text-sm text-body placeholder:text-muted"
            :class="touched && invalid ? 'border-error-500' : 'border-themed'"></textarea>
        <template x-if="touched && invalid">
            <p class="mt-1 text-xs text-error-500" x-text="$t('validation.min', { count: 5 })"></p>
        </template>
        <template x-if="!(touched && invalid)">
            <p class="mt-1 text-xs text-muted" x-text="$t('actions.evidenceHint')"></p>
        </template>
    </x-ui.modal>
</div>
