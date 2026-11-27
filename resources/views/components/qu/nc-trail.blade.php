@props(['nc' => 'nc'])
{{-- $nc é uma expressão Alpine. A trilha do tratamento: não existe seletor de
     situação nesta tela, a etapa atual é consequência do que já foi
     preenchido, e o rodapé diz exatamente o que falta para andar.
     Porte de components/qu/NcTrail.tsx. --}}
<div class="surface-card rounded-2xl border border-themed p-5"
    x-data="{
        get nc() { return {{ $nc }} },
        get current() { return $q.ncStep(this.nc.status) },
        get need() { return $q.ncNeed(this.nc) },
        get needText() {
            return this.need.key === 'finishActions'
                ? $t('trail.need.finishActions', { count: this.need.count })
                : $t('trail.need.' + this.need.key);
        },
    }">
    <div class="flex flex-wrap items-center justify-between gap-2">
        <h3 class="text-sm font-semibold text-heading" x-text="$t('trail.title')"></h3>
        <span class="text-xs text-muted" x-text="$t('trail.derived')"></span>
    </div>

    <ol class="mt-5 flex flex-col gap-3 sm:flex-row sm:items-start sm:gap-0">
        <template x-for="(status, index) in $q.NC_FLOW" :key="status">
            <li class="flex min-w-0 flex-1 items-center gap-3 sm:flex-col sm:items-center sm:gap-0">
                <div class="flex w-full items-center gap-3 sm:gap-0">
                    <span class="hidden h-0.5 flex-1 sm:block"
                        :style="`opacity: ${index === 0 ? 0 : 1}; background: ${index <= current ? 'var(--color-success-300)' : 'var(--tx-border)'}`"></span>
                    <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full"
                        :class="index < current ? 'bg-success-500 text-white' : index === current ? 'bg-brand-500 text-white' : 'bg-gray-100 text-gray-400 dark:bg-gray-800 dark:text-gray-500'">
                        <x-ui.icon-dyn expr="index < current ? 'check' : $q.NC_STATUS_ICON[status]"
                            :names="['check', 'alert-circle', 'fishbone', 'clipboard-list', 'clock', 'check-circle']"
                            :size="16" :strokeWidth="2.2" />
                    </span>
                    <span class="hidden h-0.5 flex-1 sm:block"
                        :style="`opacity: ${index === $q.NC_FLOW.length - 1 ? 0 : 1}; background: ${index < current ? 'var(--color-success-300)' : 'var(--tx-border)'}`"></span>
                    <span class="text-sm sm:hidden" :class="index === current ? 'font-semibold text-heading' : 'text-muted'"
                        x-text="$t('ncStatuses.' + status)"></span>
                </div>
                <span class="mt-2 hidden text-center text-xs sm:block"
                    :class="index === current ? 'font-semibold text-heading' : 'text-muted'"
                    x-text="$t('ncStatuses.' + status)"></span>
            </li>
        </template>
    </ol>

    <div class="mt-5 flex items-start gap-3 rounded-xl border p-4"
        :class="need.key === 'done'
            ? 'border-success-200 bg-success-50/70 dark:border-success-500/30 dark:bg-success-500/10'
            : need.key === 'reopened'
                ? 'border-error-200 bg-error-50/70 dark:border-error-500/30 dark:bg-error-500/10'
                : 'border-themed'">
        <span class="mt-0.5 inline-flex shrink-0"
            :class="need.key === 'done' ? 'text-success-600' : need.key === 'reopened' ? 'text-error-500' : 'text-brand-500'">
            <x-ui.icon-dyn expr="need.key === 'done' ? 'check-circle' : need.key === 'reopened' ? 'alert-triangle' : 'info'"
                :names="['check-circle', 'alert-triangle', 'info']" :size="18" />
        </span>
        <div class="min-w-0">
            <p class="text-sm font-medium text-heading" x-text="$t('trail.nextStep')"></p>
            <p class="mt-0.5 text-sm text-muted" x-text="needText"></p>
        </div>
    </div>
</div>
