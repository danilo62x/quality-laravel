@props([
    'audit' => 'audit',
    'readOnly' => 'false',
])
{{-- $audit e $readOnly são expressões Alpine. Checklist da auditoria: marcar
     um item como **não conforme abre uma NC vinculada** na hora, e a NC
     guarda o caminho de volta para a auditoria. Porte de
     components/qu/AuditChecklist.tsx. --}}
@php
    $options = ['conforme', 'nao-conforme', 'observacao', 'na'];
    $optionClass = [
        'conforme' => 'border-success-500 bg-success-50 text-success-700 dark:bg-success-500/15 dark:text-success-500',
        'nao-conforme' => 'border-error-500 bg-error-50 text-error-600 dark:bg-error-500/15 dark:text-error-500',
        'observacao' => 'border-warning-500 bg-warning-50 text-warning-700 dark:bg-warning-500/15 dark:text-warning-500',
        'na' => 'border-gray-400 bg-gray-100 text-gray-700 dark:bg-gray-800 dark:text-gray-300',
    ];
@endphp
<ul class="space-y-3" x-data="{
        get audit() { return {{ $audit }} },
        get readOnly() { return {{ $readOnly }} },
        linked(item) { return item.ncId === null ? null : $q.ncById($store.qms.ncs, item.ncId); },
        setResult(item, result, note) {
            const change = $store.qms.setAuditItemResult(this.audit.id, item.id, result, note);
            if (change.createdNcId !== null) {
                const created = $q.ncById($store.qms.ncs, change.createdNcId);
                $store.ui.notifyWarning($t('audits.ncCreated', { code: created ? created.code : '' }));
            }
            if (change.removedNcId !== null) $store.ui.notifySuccess($t('audits.ncRemoved'));
            if (change.keptNcId !== null) $store.ui.notifyWarning($t('audits.ncKept'));
        },
    }">
    <template x-for="item in audit.items" :key="item.id">
        <li class="rounded-xl border p-4" :class="item.result === 'nao-conforme' ? 'border-error-200 dark:border-error-500/30' : 'border-themed'">
            <div class="flex flex-wrap items-start justify-between gap-3">
                <div class="min-w-0 flex-1">
                    <span class="inline-flex items-center gap-1.5 rounded-md bg-gray-100 px-2 py-0.5 text-[11px] font-semibold text-gray-700 dark:bg-gray-800 dark:text-gray-300">
                        <x-icon name="book" :size="11" />
                        <span x-text="item.requirement"></span>
                    </span>
                    <p class="mt-2 text-sm font-medium text-heading" x-text="item.question"></p>
                </div>
            </div>

            <div class="mt-3 flex flex-wrap gap-2">
                @foreach ($options as $option)
                    <button type="button" :disabled="readOnly" :aria-pressed="item.result === '{{ $option }}'"
                        @click="setResult(item, '{{ $option }}', item.note)"
                        class="inline-flex items-center gap-1.5 rounded-lg border px-3 py-1.5 text-xs font-medium transition disabled:cursor-not-allowed disabled:opacity-60"
                        :class="item.result === '{{ $option }}' ? '{{ $optionClass[$option] }}' : 'border-themed text-muted hover:text-heading'">
                        <x-ui.icon-dyn expr="$q.RESULT_ICON['{{ $option }}']"
                            :names="['clock', 'check', 'x-circle', 'eye', 'minus']" :size="13" :strokeWidth="2.2" />
                        <span x-text="$t('auditResults.{{ $option }}')"></span>
                    </button>
                @endforeach
            </div>

            <div class="mt-3">
                <label class="mb-1.5 block text-xs font-medium text-muted" :for="'item-note-' + item.id" x-text="$t('audits.itemNote')"></label>
                <textarea :id="'item-note-' + item.id" rows="2" :disabled="readOnly" :value="item.note"
                    @change="setResult(item, item.result, $event.target.value)"
                    :placeholder="$t('audits.itemNotePlaceholder')"
                    class="focus-ring w-full rounded-lg border border-themed bg-transparent px-3 py-2 text-sm text-body placeholder:text-muted disabled:cursor-not-allowed disabled:opacity-60"></textarea>
            </div>

            <template x-if="linked(item)">
                <a :href="'{{ url('/app/nao-conformidades') }}/' + linked(item).id"
                    class="mt-3 flex flex-wrap items-center gap-2 rounded-lg border border-dashed border-error-300 bg-error-50/60 px-3 py-2 text-xs transition hover:border-error-500 dark:border-error-500/40 dark:bg-error-500/10">
                    <x-icon name="link" :size="13" class="text-error-500" />
                    <span class="font-semibold text-error-600 dark:text-error-500" x-text="linked(item).code"></span>
                    <span class="min-w-0 flex-1 truncate text-muted" x-text="linked(item).title"></span>
                    <x-qu.nc-status-pill status="linked(item).status" />
                </a>
            </template>
        </li>
    </template>
</ul>
