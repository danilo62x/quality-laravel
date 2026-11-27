@props([
    'open' => 'false',
    'close' => '',
    'ncId' => 'null',
    'people' => '$store.qms.people',
])
{{-- $open, $ncId e $people são expressões Alpine; $close é o corpo do @click
     de fechar. Nova ação do plano: tipo, o quê, responsável e prazo. Porte de
     NewActionDialog em components/qu/ActionDialog.tsx. --}}
@php
    $kinds = ['contencao', 'corretiva', 'preventiva'];
@endphp
<div x-data="{
        kind: 'corretiva',
        what: '',
        ownerId: ({{ $people }})[0]?.id ?? 1,
        dueAt: (() => { const d = new Date(); d.setDate(d.getDate() + 30); return d.toISOString().slice(0, 10); })(),
        touched: false,
        get invalid() { return this.what.trim().length < 5 },
        reset() {
            this.kind = 'corretiva';
            this.what = '';
            this.ownerId = ({{ $people }})[0]?.id ?? 1;
            const d = new Date();
            d.setDate(d.getDate() + 30);
            this.dueAt = d.toISOString().slice(0, 10);
            this.touched = false;
        },
        submit() {
            this.touched = true;
            if (this.invalid) return;
            $store.qms.addAction({{ $ncId }}, {
                kind: this.kind,
                what: this.what.trim(),
                ownerId: this.ownerId,
                dueAt: new Date(this.dueAt + 'T12:00:00').toISOString(),
            });
            $store.ui.notifySuccess($t('actions.added'));
            {{ $close }};
        },
    }"
    x-effect="if ({{ $open }}) reset()">
    <x-ui.modal :open="$open" :close="$close" title="$t('actions.newTitle')" subtitle="$t('actions.newSubtitle')" size="lg">
        <x-slot:footer>
            <button type="button" @click="{{ $close }}"
                class="focus-ring rounded-lg border border-themed px-4 py-2 text-sm font-medium text-body"
                x-text="$t('common.cancel')"></button>
            <button type="button" @click="submit()"
                class="focus-ring rounded-lg bg-brand-500 px-4 py-2 text-sm font-medium text-white hover:bg-brand-600"
                x-text="$t('actions.add')"></button>
        </x-slot:footer>

        <div class="space-y-4">
            <div>
                <span class="mb-1.5 block text-sm font-medium text-heading" x-text="$t('actions.kind')"></span>
                <div class="grid grid-cols-3 gap-2">
                    @foreach ($kinds as $k)
                        <button type="button" @click="kind = '{{ $k }}'" :aria-pressed="kind === '{{ $k }}'"
                            class="rounded-lg border px-3 py-2 text-sm font-medium transition"
                            :class="kind === '{{ $k }}'
                                ? 'border-brand-500 bg-brand-50 text-brand-600 dark:bg-brand-500/15 dark:text-brand-400'
                                : 'border-themed text-body hover:text-heading'"
                            x-text="$t('actionKinds.{{ $k }}')"></button>
                    @endforeach
                </div>
            </div>

            <div>
                <label class="mb-1.5 block text-sm font-medium text-heading" for="action-what" x-text="$t('actions.what')"></label>
                <textarea id="action-what" rows="3" x-model="what" :placeholder="$t('actions.whatPlaceholder')"
                    class="focus-ring w-full rounded-lg border bg-transparent px-3.5 py-2.5 text-sm text-body placeholder:text-muted"
                    :class="touched && invalid ? 'border-error-500' : 'border-themed'"></textarea>
                <template x-if="touched && invalid">
                    <p class="mt-1 text-xs text-error-500" x-text="$t('validation.min', { count: 5 })"></p>
                </template>
            </div>

            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <label class="mb-1.5 block text-sm font-medium text-heading" for="action-owner" x-text="$t('actions.owner')"></label>
                    <select id="action-owner" x-model.number="ownerId"
                        class="focus-ring w-full rounded-lg border border-themed bg-transparent px-3.5 py-2.5 text-sm text-body">
                        <template x-for="p in {{ $people }}" :key="p.id">
                            <option :value="p.id" x-text="p.name"></option>
                        </template>
                    </select>
                </div>
                <div>
                    <label class="mb-1.5 block text-sm font-medium text-heading" for="action-due" x-text="$t('actions.due')"></label>
                    <input id="action-due" type="date" x-model="dueAt"
                        class="focus-ring w-full rounded-lg border border-themed bg-transparent px-3.5 py-2.5 text-sm text-body" />
                </div>
            </div>
        </div>
    </x-ui.modal>
</div>
