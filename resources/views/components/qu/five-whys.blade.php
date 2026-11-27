@props(['nc' => 'nc'])
{{-- $nc é uma expressão Alpine. Cinco porquês em cadeia: o campo seguinte só
     abre quando o anterior está respondido, e apagar um deles derruba os de
     baixo. Porte de components/qu/FiveWhys.tsx. --}}
@php
    $categories = ['metodo', 'maquina', 'mao-de-obra', 'material', 'medida', 'meio-ambiente'];
@endphp
<div class="space-y-6" x-data="{
        get nc() { return {{ $nc }} },
        get answered() { return $q.filledWhys(this.nc).length },
        get next() { return $q.nextWhyIndex(this.nc.whys) },
        get rootCause() {
            const filled = this.nc.whys.filter((w) => w.trim() !== '');
            return this.answered > 0 ? filled[this.answered - 1] : '';
        },
        setWhy(index, text) { $store.qms.setWhy(this.nc.id, index, text); },
        setCause(category) { $store.qms.setCauseCategory(this.nc.id, this.nc.causeCategory === category ? null : category); },
    }">
    <section class="surface-card rounded-2xl border border-themed p-5">
        <div class="flex flex-wrap items-center justify-between gap-2">
            <div>
                <h3 class="text-sm font-semibold text-heading" x-text="$t('causeTab.whysTitle')"></h3>
                <p class="mt-0.5 text-xs text-muted" x-text="$t('causeTab.whysHint')"></p>
            </div>
            <span class="rounded-full bg-brand-50 px-3 py-1 text-xs font-medium text-brand-600 dark:bg-brand-500/15 dark:text-brand-400"
                x-text="$t('causeTab.answered', { count: answered })"></span>
        </div>

        <ol class="mt-5 space-y-4">
            <template x-for="(why, index) in nc.whys" :key="index">
                <li class="flex gap-3">
                    <span class="mt-1 flex h-8 w-8 shrink-0 items-center justify-center rounded-full text-xs font-bold"
                        :class="why.trim() !== ''
                            ? 'bg-brand-500 text-white'
                            : $q.whyEnabled(nc.whys, index)
                                ? 'bg-brand-50 text-brand-600 dark:bg-brand-500/15 dark:text-brand-400'
                                : 'bg-gray-100 text-gray-400 dark:bg-gray-800 dark:text-gray-500'"
                        x-text="index + 1"></span>
                    <div class="min-w-0 flex-1">
                        <label class="mb-1.5 block text-xs font-medium text-muted" :for="'why-' + index"
                            x-text="$t('causeTab.whyLabel', { number: index + 1 })"></label>
                        <textarea :id="'why-' + index" rows="2" :value="why" :disabled="!$q.whyEnabled(nc.whys, index)"
                            :placeholder="$q.whyEnabled(nc.whys, index) ? $t('causeTab.whyPlaceholder') : $t('causeTab.locked')"
                            @input="setWhy(index, $event.target.value)"
                            class="focus-ring w-full rounded-lg border bg-transparent px-3.5 py-2.5 text-sm text-body placeholder:text-muted"
                            :class="[
                                $q.whyEnabled(nc.whys, index) ? 'border-themed' : 'cursor-not-allowed border-dashed border-themed opacity-60',
                                index === next ? 'border-brand-300 dark:border-brand-500/40' : '',
                            ]"></textarea>
                        <template x-if="!$q.whyEnabled(nc.whys, index)">
                            <p class="mt-1 flex items-center gap-1.5 text-xs text-muted">
                                <x-icon name="lock" :size="12" />
                                <span x-text="$t('causeTab.lockedHint', { number: index })"></span>
                            </p>
                        </template>
                    </div>
                </li>
            </template>
        </ol>

        <template x-if="answered > 0">
            <div class="mt-5 rounded-xl border border-brand-200 bg-brand-50/60 p-4 dark:border-brand-500/30 dark:bg-brand-500/10">
                <p class="flex items-center gap-2 text-xs font-semibold text-brand-600 dark:text-brand-400">
                    <x-icon name="lightbulb" :size="14" />
                    <span x-text="answered === 5 ? $t('causeTab.rootCause') : $t('causeTab.partialCause')"></span>
                </p>
                <p class="mt-1 text-sm text-body" x-text="rootCause"></p>
            </div>
        </template>
    </section>

    <section class="surface-card rounded-2xl border border-themed p-5">
        <h3 class="text-sm font-semibold text-heading" x-text="$t('causeTab.ishikawaTitle')"></h3>
        <p class="mt-0.5 text-xs text-muted" x-text="$t('causeTab.ishikawaHint')"></p>

        <div class="mt-4 grid grid-cols-2 gap-3 sm:grid-cols-3">
            @foreach ($categories as $category)
                <button type="button" @click="setCause('{{ $category }}')"
                    :aria-pressed="nc.causeCategory === '{{ $category }}'"
                    class="flex items-center gap-2.5 rounded-xl border px-3 py-3 text-left text-sm font-medium transition"
                    :class="nc.causeCategory === '{{ $category }}'
                        ? 'border-brand-500 bg-brand-50 text-brand-600 dark:bg-brand-500/15 dark:text-brand-400'
                        : 'border-themed text-body hover:border-brand-300 hover:text-heading'">
                    <x-icon name="{{ ['metodo' => 'list', 'maquina' => 'wrench', 'mao-de-obra' => 'users', 'material' => 'package', 'medida' => 'target', 'meio-ambiente' => 'globe'][$category] }}" :size="18" />
                    <span class="min-w-0 truncate" x-text="$t('causes.{{ $category }}')"></span>
                </button>
            @endforeach
        </div>

        <p class="mt-4 flex items-start gap-2 text-xs text-muted">
            <x-ui.icon-dyn expr="$q.causeComplete(nc) ? 'check-circle' : 'info'" :names="['check-circle', 'info']"
                :size="14" iconClass="mt-0.5 shrink-0" />
            <span x-text="$q.causeComplete(nc) ? $t('causeTab.complete') : $t('causeTab.incomplete')"></span>
        </p>
    </section>
</div>
