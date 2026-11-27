{{-- Porte de src/pages/app/NcDetailPage.tsx.

     A NC é resolvida pelo id OU código NO CLIENTE ($store.qms.ncByRef), e não
     no servidor: assim registrar causa, adicionar ação ou verificar eficácia
     atualiza a ficha inteira sem recarregar. --}}
<x-layout.app :pageTitle="$pageTitle ?? null">
    <div x-data="ncDetailPage(@js($ncRef))">
        {{-- Referência que não existe: mesmo estado vazio do React. --}}
        <template x-if="!nc">
            <div class="surface-card rounded-2xl border">
                <x-ui.empty-state icon="alert-triangle" title="$t('ncs.notFound')" description="$t('ncs.notFoundDesc')">
                    <a href="{{ url('/app/nao-conformidades') }}"
                        class="inline-flex h-10 items-center gap-2 rounded-lg bg-brand-500 px-4 text-sm font-medium text-white">
                        <x-icon name="arrow-left" :size="16" />
                        <span x-text="$t('appNav.ncs')"></span>
                    </a>
                </x-ui.empty-state>
            </div>
        </template>

        <template x-if="nc">
            <div>
                @php
                    $crumbs = [
                        ['expr' => "\$t('brand')", 'href' => url('/app'), 'icon' => 'shield-check'],
                        ['expr' => "\$t('ncs.pageTitle')", 'href' => url('/app/nao-conformidades')],
                        ['expr' => 'nc.code'],
                    ];
                @endphp
                <x-app.page-header title="nc.title" subtitle="$t('detail.subtitle', { code: nc.code })" :crumbs="$crumbs">
                    <x-slot:action>
                        <a href="{{ url('/app/nao-conformidades') }}"
                            class="inline-flex h-11 items-center gap-2 rounded-lg border border-themed px-4 text-sm font-medium text-body transition hover:text-heading">
                            <x-icon name="arrow-left" :size="16" />
                            <span x-text="$t('common.back')"></span>
                        </a>
                    </x-slot:action>
                </x-app.page-header>

                <div class="mb-6 flex flex-wrap items-center gap-2">
                    <x-qu.nc-status-pill status="nc.status" />
                    <x-qu.severity-pill severity="nc.severity" />
                    <x-qu.origin-badge origin="nc.origin" />
                </div>

                <div class="mb-6">
                    <x-qu.nc-trail nc="nc" />
                </div>

                @php
                    $tabs = [
                        ['label' => "\$t('detail.tabs.record')", 'icon' => 'file-text'],
                        ['label' => "\$t('detail.tabs.cause')", 'icon' => 'fishbone'],
                        ['label' => "\$t('detail.tabs.actions')", 'icon' => 'clipboard-list'],
                        ['label' => "\$t('detail.tabs.effectiveness')", 'icon' => 'shield-check'],
                    ];
                @endphp
                <x-ui.tabs :tabs="$tabs" model="tab" />

                {{-- ---- Aba: registro ---- --}}
                <div x-show="tab === 0" class="mt-6">
                    <div class="grid gap-6 lg:grid-cols-3">
                        <div class="min-w-0 space-y-5 lg:col-span-2">
                            <section class="surface-card rounded-2xl border p-5">
                                <h3 class="text-sm font-semibold text-heading" x-text="$t('detail.what')"></h3>
                                <p class="mt-2 text-sm text-body" x-text="nc.description"></p>
                            </section>

                            <section class="surface-card rounded-2xl border p-5">
                                <h3 class="text-sm font-semibold text-heading" x-text="$t('detail.evidence')"></h3>
                                <p class="mt-2 flex items-start gap-2 rounded-xl border border-dashed border-themed p-3 text-sm text-body">
                                    <x-icon name="paperclip" :size="16" class="mt-0.5 shrink-0 text-brand-500" />
                                    <span x-text="nc.evidence || $t('detail.noEvidence')"></span>
                                </p>
                            </section>

                            <template x-if="audit">
                                <section class="surface-card rounded-2xl border border-brand-200 p-5 dark:border-brand-500/30">
                                    <h3 class="flex items-center gap-2 text-sm font-semibold text-heading">
                                        <x-icon name="clipboard-check" :size="16" class="text-brand-500" />
                                        <span x-text="$t('detail.fromAudit')"></span>
                                    </h3>
                                    <p class="mt-2 text-sm text-muted" x-text="$t('detail.fromAuditDesc')"></p>
                                    <a href="{{ url('/app/auditorias') }}"
                                        class="mt-3 inline-flex items-center gap-2 rounded-lg border border-themed px-3 py-2 text-sm font-medium text-body transition hover:text-heading">
                                        <span class="font-semibold text-brand-500" x-text="audit.code"></span>
                                        <span class="max-w-xs truncate text-muted" x-text="audit.standard"></span>
                                        <x-icon name="arrow-right" :size="14" />
                                    </a>
                                </section>
                            </template>
                        </div>

                        <aside class="min-w-0 space-y-5">
                            <section class="surface-card rounded-2xl border p-5">
                                <h3 class="text-sm font-semibold text-heading" x-text="$t('detail.record')"></h3>
                                <dl class="mt-4 space-y-4 text-sm">
                                    <div>
                                        <dt class="text-xs text-muted" x-text="$t('detail.where')"></dt>
                                        <dd class="mt-0.5 text-body" x-text="nc.location || '—'"></dd>
                                        <template x-if="process">
                                            <dd class="mt-1 inline-flex items-center gap-1.5 text-xs text-muted">
                                                <x-ui.icon-dyn expr="process?.icon"
                                                    :names="['briefcase', 'sliders', 'truck', 'factory', 'shield-check', 'wrench', 'package', 'users']" :size="12" />
                                                <span x-text="process?.name"></span>
                                            </dd>
                                        </template>
                                    </div>
                                    <div>
                                        <dt class="text-xs text-muted" x-text="$t('detail.when')"></dt>
                                        <dd class="mt-0.5 text-body" x-text="$date(nc.openedAt)"></dd>
                                        <dd class="mt-0.5 text-xs text-muted" x-text="$t('detail.age', { count: $q.ncAgeDays(nc, now) })"></dd>
                                    </div>
                                    <div>
                                        <dt class="text-xs text-muted" x-text="$t('ncs.due')"></dt>
                                        <dd class="mt-0.5" :class="late ? 'font-medium text-error-500' : 'text-body'" x-text="$date(nc.dueAt)"></dd>
                                        <dd class="mt-0.5 text-xs text-muted"
                                            x-text="nc.status === 'encerrada'
                                                ? $t('ncs.closed')
                                                : (left < 0 ? $t('ncs.overdueBy', { count: -left }) : $t('ncs.dueIn', { count: left }))"></dd>
                                    </div>
                                    <div>
                                        <dt class="text-xs text-muted" x-text="$t('ncs.openedBy')"></dt>
                                        <dd class="mt-1">
                                            <template x-if="nc.anonymous">
                                                <span class="inline-flex items-center gap-2 rounded-lg border border-dashed border-themed px-3 py-2 text-sm text-muted">
                                                    <x-icon name="eye-off" :size="15" />
                                                    <span x-text="$t('detail.anonymousAuthor')"></span>
                                                </span>
                                            </template>
                                            <template x-if="!nc.anonymous">
                                                <span class="inline-flex items-center gap-2 text-sm text-body">
                                                    <x-ui.avatar src="author?.avatar ?? null" name="author?.name ?? ''" size="sm" />
                                                    <span x-text="author?.name ?? '—'"></span>
                                                </span>
                                            </template>
                                        </dd>
                                    </div>
                                </dl>
                            </section>

                            <section class="surface-card rounded-2xl border p-5">
                                <h3 class="text-sm font-semibold text-heading" x-text="$t('detail.classification')"></h3>
                                <div class="mt-3 flex flex-wrap gap-2">
                                    <x-qu.origin-badge origin="nc.origin" />
                                    <x-qu.severity-pill severity="nc.severity" />
                                    <template x-if="nc.causeCategory">
                                        <x-qu.cause-badge category="nc.causeCategory" />
                                    </template>
                                </div>
                            </section>
                        </aside>
                    </div>
                </div>

                {{-- ---- Aba: causa ---- --}}
                <div x-show="tab === 1" class="mt-6">
                    <x-qu.five-whys nc="nc" />
                </div>

                {{-- ---- Aba: ações ---- --}}
                <div x-show="tab === 2" class="mt-6">
                    <x-qu.action-list nc="nc" now="now" add="newActionOpen = true" complete="completing = action" />
                </div>

                {{-- ---- Aba: eficácia ---- --}}
                <div x-show="tab === 3" class="mt-6">
                    <x-qu.effectiveness-panel nc="nc" now="now" goToActions="tab = 2" />
                </div>
            </div>
        </template>

        <x-qu.action-new-dialog ncId="nc?.id ?? null" open="newActionOpen" close="newActionOpen = false" />
        <x-qu.action-complete-dialog ncId="nc?.id ?? null" action="completing" close="completing = null" />
    </div>

    @push('scripts')
        <script>
            function ncDetailPage(ref) {
                return {
                    ref,
                    tab: 0,
                    newActionOpen: false,
                    completing: null,
                    now: new Date(),
                    get nc() { return $q.ncByRef($store.qms.ncs, this.ref) ?? null; },
                    get process() { return this.nc ? $q.processById($store.qms.processes, this.nc.processId) : null; },
                    get author() { return this.nc ? $q.ncAuthor(this.nc, $store.qms.people) : null; },
                    get audit() { return this.nc ? ($q.auditById($store.qms.audits, this.nc.auditId) ?? null) : null; },
                    get late() { return this.nc ? $q.isNcLate(this.nc, this.now) : false; },
                    get left() { return this.nc ? $q.daysUntil(this.nc.dueAt, this.now) : 0; },
                };
            }
        </script>
    @endpush
</x-layout.app>
