@props([
    'open' => 'false',
    'close' => '',
    'processes' => '$store.qms.processes',
    'people' => '$store.qms.people',
])
{{-- $open, $processes e $people são expressões Alpine; $close é o corpo do
     @click de fechar. Abertura de NC pela área logada — o registro nasce sem
     causa e sem ações. Porte de components/qu/NcDialog.tsx. --}}
@php
    $origins = ['processo', 'cliente', 'fornecedor', 'auditoria', 'publico'];
    $severities = ['baixa', 'media', 'alta', 'critica'];
    $dueBySeverity = ['critica' => 15, 'alta' => 30, 'media' => 45, 'baixa' => 60];
@endphp
<div x-data="{
        title: '',
        description: '',
        processId: ({{ $processes }})[0]?.id ?? 1,
        origin: 'processo',
        severity: 'media',
        location: '',
        evidence: '',
        openedById: ({{ $people }})[0]?.id ?? 1,
        touched: false,
        dueBySeverity: {{ json_encode($dueBySeverity) }},
        get titleInvalid() { return this.title.trim().length < 5 },
        get descInvalid() { return this.description.trim().length < 10 },
        reset() {
            this.title = '';
            this.description = '';
            this.processId = ({{ $processes }})[0]?.id ?? 1;
            this.origin = 'processo';
            this.severity = 'media';
            this.location = '';
            this.evidence = '';
            this.openedById = ({{ $people }})[0]?.id ?? 1;
            this.touched = false;
        },
        submit() {
            this.touched = true;
            if (this.titleInvalid || this.descInvalid) return;
            const nc = $store.qms.openNc({
                title: this.title.trim(),
                description: this.description.trim(),
                processId: this.processId,
                origin: this.origin,
                severity: this.severity,
                location: this.location.trim(),
                evidence: this.evidence.trim(),
                openedById: this.openedById,
                anonymous: false,
                dueInDays: this.dueBySeverity[this.severity],
            });
            $store.ui.notifySuccess($t('ncs.created', { code: nc.code }));
            {{ $close }};
        },
    }"
    x-effect="if ({{ $open }}) reset()">
    <x-ui.modal :open="$open" :close="$close" title="$t('ncs.newTitle')" subtitle="$t('ncs.newSubtitle')" size="xl">
        <x-slot:footer>
            <button type="button" @click="{{ $close }}"
                class="focus-ring rounded-lg border border-themed px-4 py-2 text-sm font-medium text-body"
                x-text="$t('common.cancel')"></button>
            <button type="button" @click="submit()"
                class="focus-ring rounded-lg bg-brand-500 px-4 py-2 text-sm font-medium text-white hover:bg-brand-600"
                x-text="$t('ncs.open')"></button>
        </x-slot:footer>

        <div class="space-y-4">
            <div>
                <label class="mb-1.5 block text-sm font-medium text-heading" for="nc-title" x-text="$t('ncs.title')"></label>
                <input id="nc-title" x-model="title" :placeholder="$t('ncs.titlePlaceholder')"
                    class="focus-ring w-full rounded-lg border bg-transparent px-3.5 py-2.5 text-sm text-body placeholder:text-muted"
                    :class="touched && titleInvalid ? 'border-error-500' : 'border-themed'" />
                <template x-if="touched && titleInvalid">
                    <p class="mt-1 text-xs text-error-500" x-text="$t('validation.min', { count: 5 })"></p>
                </template>
            </div>

            <div>
                <label class="mb-1.5 block text-sm font-medium text-heading" for="nc-desc" x-text="$t('ncs.description')"></label>
                <textarea id="nc-desc" rows="3" x-model="description" :placeholder="$t('ncs.descriptionPlaceholder')"
                    class="focus-ring w-full rounded-lg border bg-transparent px-3.5 py-2.5 text-sm text-body placeholder:text-muted"
                    :class="touched && descInvalid ? 'border-error-500' : 'border-themed'"></textarea>
                <template x-if="touched && descInvalid">
                    <p class="mt-1 text-xs text-error-500" x-text="$t('validation.min', { count: 10 })"></p>
                </template>
            </div>

            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <label class="mb-1.5 block text-sm font-medium text-heading" for="nc-process" x-text="$t('ncs.process')"></label>
                    <select id="nc-process" x-model.number="processId"
                        class="focus-ring w-full rounded-lg border border-themed bg-transparent px-3.5 py-2.5 text-sm text-body">
                        <template x-for="p in {{ $processes }}" :key="p.id">
                            <option :value="p.id" x-text="p.name"></option>
                        </template>
                    </select>
                </div>
                <div>
                    <label class="mb-1.5 block text-sm font-medium text-heading" for="nc-origin" x-text="$t('ncs.origin')"></label>
                    <select id="nc-origin" x-model="origin"
                        class="focus-ring w-full rounded-lg border border-themed bg-transparent px-3.5 py-2.5 text-sm text-body">
                        @foreach ($origins as $o)
                            <option value="{{ $o }}" x-text="$t('origins.{{ $o }}')"></option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="mb-1.5 block text-sm font-medium text-heading" for="nc-severity" x-text="$t('ncs.severity')"></label>
                    <select id="nc-severity" x-model="severity"
                        class="focus-ring w-full rounded-lg border border-themed bg-transparent px-3.5 py-2.5 text-sm text-body">
                        @foreach ($severities as $s)
                            <option value="{{ $s }}" x-text="$t('severities.{{ $s }}')"></option>
                        @endforeach
                    </select>
                    <p class="mt-1 text-xs text-muted" x-text="$t('ncs.dueHint', { count: dueBySeverity[severity] })"></p>
                </div>
                <div>
                    <label class="mb-1.5 block text-sm font-medium text-heading" for="nc-owner" x-text="$t('ncs.openedBy')"></label>
                    <select id="nc-owner" x-model.number="openedById"
                        class="focus-ring w-full rounded-lg border border-themed bg-transparent px-3.5 py-2.5 text-sm text-body">
                        <template x-for="p in {{ $people }}" :key="p.id">
                            <option :value="p.id" x-text="p.name"></option>
                        </template>
                    </select>
                </div>
            </div>

            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <label class="mb-1.5 block text-sm font-medium text-heading" for="nc-location" x-text="$t('ncs.location')"></label>
                    <input id="nc-location" x-model="location" :placeholder="$t('ncs.locationPlaceholder')"
                        class="focus-ring w-full rounded-lg border border-themed bg-transparent px-3.5 py-2.5 text-sm text-body placeholder:text-muted" />
                </div>
                <div>
                    <label class="mb-1.5 block text-sm font-medium text-heading" for="nc-evidence" x-text="$t('ncs.evidence')"></label>
                    <input id="nc-evidence" x-model="evidence" :placeholder="$t('ncs.evidencePlaceholder')"
                        class="focus-ring w-full rounded-lg border border-themed bg-transparent px-3.5 py-2.5 text-sm text-body placeholder:text-muted" />
                </div>
            </div>
        </div>
    </x-ui.modal>
</div>
