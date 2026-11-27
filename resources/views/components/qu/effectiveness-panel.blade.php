@props([
    'nc' => 'nc',
    'now' => 'new Date()',
    'goToActions' => '',
])
{{-- $nc e $now são expressões Alpine; $goToActions é o corpo do @click que
     leva para a aba de ações. Verificação de eficácia: ela **não existe**
     enquanto o plano de ação não fecha — em vez de um botão desabilitado sem
     explicação, a tela diz quantas ações faltam e quantas já estão atrasadas.
     Porte de components/qu/EffectivenessPanel.tsx. --}}
<div x-data="{
        get nc() { return {{ $nc }} },
        get now() { return {{ $now }} },
        get check() { return $q.effectivenessCheck(this.nc, this.now) },
        ok: true,
        note: '',
        touched: false,
        get invalid() { return this.note.trim().length < 10 },
        submit() {
            this.touched = true;
            if (this.invalid) return;
            const result = $store.qms.verifyEffectiveness(this.nc.id, this.ok, this.note.trim());
            if (result.ok) {
                if (this.ok) $store.ui.notifySuccess($t('effectiveness.closed', { code: this.nc.code }));
                else $store.ui.notifyWarning($t('effectiveness.reopened'));
                this.note = '';
                this.touched = false;
                return;
            }
            $store.ui.notifyError(
                result.reason === 'openActions'
                    ? $t('effectiveness.blockedOpen', { count: result.pending })
                    : $t('effectiveness.blockedNoActions')
            );
        },
        clear() {
            $store.qms.clearEffectiveness(this.nc.id);
            $store.ui.notifyWarning($t('effectiveness.cleared'));
        },
    }">
    {{-- Já verificada: mostra o veredito e permite refazer. --}}
    <template x-if="nc.effectiveness">
        <div class="surface-card rounded-2xl border p-5"
            :class="nc.effectiveness.ok ? 'border-success-200 dark:border-success-500/30' : 'border-error-200 dark:border-error-500/30'">
            <div class="flex items-start gap-3">
                <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl"
                    :class="nc.effectiveness.ok ? 'bg-success-50 text-success-600 dark:bg-success-500/15' : 'bg-error-50 text-error-500 dark:bg-error-500/15'">
                    <x-ui.icon-dyn expr="nc.effectiveness.ok ? 'shield-check' : 'alert-triangle'"
                        :names="['shield-check', 'alert-triangle']" :size="22" />
                </span>
                <div class="min-w-0 flex-1">
                    <h3 class="text-sm font-semibold text-heading"
                        x-text="nc.effectiveness.ok ? $t('effectiveness.confirmed') : $t('effectiveness.failed')"></h3>
                    <p class="mt-0.5 text-xs text-muted" x-text="$t('effectiveness.checkedOn', { date: $date(nc.effectiveness.checkedAt) })"></p>
                    <p class="mt-3 text-sm text-body" x-text="nc.effectiveness.note"></p>
                    <template x-if="!nc.effectiveness.ok">
                        <p class="mt-3 rounded-lg border border-error-200 bg-error-50/70 px-3 py-2 text-xs text-error-600 dark:border-error-500/30 dark:bg-error-500/10 dark:text-error-500"
                            x-text="$t('effectiveness.failedHint')"></p>
                    </template>
                    <button type="button" @click="clear()"
                        class="focus-ring mt-4 inline-flex h-9 items-center gap-1.5 rounded-lg border border-themed px-3 text-xs font-medium text-body transition hover:text-heading">
                        <x-icon name="refresh-cw" :size="14" />
                        <span x-text="$t('effectiveness.redo')"></span>
                    </button>
                </div>
            </div>
        </div>
    </template>

    {{-- Bloqueada: a tela explica o que falta em vez de esconder o motivo. --}}
    <template x-if="!nc.effectiveness && !check.can">
        <div class="surface-card rounded-2xl border border-warning-200 p-5 dark:border-warning-500/30">
            <div class="flex items-start gap-3">
                <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-warning-50 text-warning-600 dark:bg-warning-500/15">
                    <x-icon name="lock" :size="22" />
                </span>
                <div class="min-w-0 flex-1">
                    <h3 class="text-sm font-semibold text-heading" x-text="$t('effectiveness.blockedTitle')"></h3>
                    <p class="mt-1 text-sm text-muted"
                        x-text="check.reason === 'noActions' ? $t('effectiveness.blockedNoActions') : $t('effectiveness.blockedOpen', { count: check.pending })"></p>
                    <template x-if="check.reason === 'openActions' && check.late > 0">
                        <p class="mt-1 text-sm text-error-500" x-text="$t('effectiveness.blockedLate', { count: check.late })"></p>
                    </template>
                    <button type="button" @click="{{ $goToActions }}"
                        class="focus-ring mt-4 inline-flex h-9 items-center gap-1.5 rounded-lg bg-brand-500 px-3 text-xs font-medium text-white transition hover:bg-brand-600">
                        <x-icon name="arrow-right" :size="14" />
                        <span x-text="check.reason === 'noActions' ? $t('effectiveness.goPlan') : $t('effectiveness.goActions')"></span>
                    </button>
                </div>
            </div>
        </div>
    </template>

    {{-- Liberada: plano concluído, verificação em aberto. --}}
    <template x-if="!nc.effectiveness && check.can">
        <div class="surface-card rounded-2xl border border-themed p-5">
            <div class="flex items-start gap-3">
                <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-brand-50 text-brand-500 dark:bg-brand-500/15">
                    <x-icon name="shield-check" :size="22" />
                </span>
                <div class="min-w-0 flex-1">
                    <h3 class="text-sm font-semibold text-heading" x-text="$t('effectiveness.readyTitle')"></h3>
                    <p class="mt-0.5 text-xs text-muted"
                        x-text="check.ripe ? $t('effectiveness.ripe') : $t('effectiveness.waitUntil', { date: $date(check.suggestedFrom) })"></p>

                    <div class="mt-4 grid grid-cols-2 gap-2 sm:max-w-sm">
                        <button type="button" @click="ok = true" :aria-pressed="ok"
                            class="rounded-lg border px-3 py-2 text-sm font-medium transition"
                            :class="ok
                                ? 'border-success-500 bg-success-50 text-success-700 dark:bg-success-500/15 dark:text-success-500'
                                : 'border-themed text-body hover:text-heading'"
                            x-text="$t('effectiveness.wasEffective')"></button>
                        <button type="button" @click="ok = false" :aria-pressed="!ok"
                            class="rounded-lg border px-3 py-2 text-sm font-medium transition"
                            :class="!ok
                                ? 'border-error-500 bg-error-50 text-error-600 dark:bg-error-500/15 dark:text-error-500'
                                : 'border-themed text-body hover:text-heading'"
                            x-text="$t('effectiveness.wasNotEffective')"></button>
                    </div>

                    <label class="mt-4 mb-1.5 block text-sm font-medium text-heading" for="eff-note" x-text="$t('effectiveness.note')"></label>
                    <textarea id="eff-note" rows="3" x-model="note" :placeholder="$t('effectiveness.notePlaceholder')"
                        class="focus-ring w-full rounded-lg border bg-transparent px-3.5 py-2.5 text-sm text-body placeholder:text-muted"
                        :class="touched && invalid ? 'border-error-500' : 'border-themed'"></textarea>
                    <template x-if="touched && invalid">
                        <p class="mt-1 text-xs text-error-500" x-text="$t('validation.min', { count: 10 })"></p>
                    </template>
                    <template x-if="!(touched && invalid)">
                        <p class="mt-1 text-xs text-muted" x-text="$t('effectiveness.noteHint')"></p>
                    </template>

                    <button type="button" @click="submit()"
                        class="focus-ring mt-4 inline-flex h-10 items-center gap-2 rounded-lg bg-brand-500 px-4 text-sm font-medium text-white transition hover:bg-brand-600">
                        <x-icon name="check" :size="16" />
                        <span x-text="$t('effectiveness.register')"></span>
                    </button>
                </div>
            </div>
        </div>
    </template>
</div>
