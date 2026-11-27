{{-- Porte de src/pages/public/CertificationsPage.tsx. --}}
<x-layout.public :pageTitle="$pageTitle ?? null">
    <div x-data="certificationsPage()">
        <section class="relative overflow-hidden bg-gradient-to-br from-brand-700 to-brand-900">
            <div class="absolute inset-0" aria-hidden="true">
                <img :src="quImage('certificacao-auditoria', 1400, 600)" alt="" class="h-full w-full object-cover opacity-20" />
                <div class="absolute inset-0 bg-gradient-to-br from-brand-800/85 to-brand-900/90"></div>
            </div>
            <div class="relative mx-auto max-w-7xl px-4 py-16 sm:px-6 lg:px-8">
                <h1 class="text-3xl font-bold text-white sm:text-title-md" x-text="$t('certs.pageTitle')"></h1>
                <p class="mt-4 max-w-2xl text-base text-white/85" x-text="$t('certs.pageSubtitle')"></p>
                <p class="mt-6 max-w-3xl rounded-xl bg-white/10 p-4 text-sm text-white/90">
                    <span class="font-semibold" x-text="$t('certs.scopeLabel') + ': '"></span>
                    <span x-text="organization.scope"></span>
                </p>
            </div>
        </section>

        <section class="mx-auto max-w-7xl px-4 py-16 sm:px-6 lg:px-8">
            <div class="space-y-8">
                <template x-for="cert in certifications" :key="cert.id">
                    <article class="surface-card overflow-hidden rounded-2xl border shadow-theme-sm">
                        <div class="flex flex-col gap-6 p-6 lg:flex-row">
                            <div class="min-w-0 flex-1">
                                <div class="flex flex-wrap items-center gap-3">
                                    <span class="flex h-12 w-12 items-center justify-center rounded-xl bg-brand-50 text-brand-500 dark:bg-brand-500/15">
                                        <x-icon name="award" :size="22" />
                                    </span>
                                    <div class="min-w-0">
                                        <h2 class="text-lg font-semibold text-heading" x-text="cert.standard"></h2>
                                        <p class="text-sm text-muted" x-text="cert.title"></p>
                                    </div>
                                    <template x-if="$q.daysUntil(cert.validUntil, now) <= 180">
                                        <x-ui.badge color="'warning'" icon="clock">
                                            <span x-text="$t('certs.renewSoon')"></span>
                                        </x-ui.badge>
                                    </template>
                                    <template x-if="$q.daysUntil(cert.validUntil, now) > 180">
                                        <x-ui.badge color="'success'" icon="check-circle">
                                            <span x-text="$t('certs.valid')"></span>
                                        </x-ui.badge>
                                    </template>
                                </div>

                                <p class="mt-4 text-sm text-body" x-text="cert.scope"></p>

                                <dl class="mt-5 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
                                    <div class="rounded-xl border border-themed px-3 py-2.5">
                                        <dt class="text-xs text-muted" x-text="$t('certs.body')"></dt>
                                        <dd class="mt-0.5 text-sm font-medium text-heading" x-text="cert.body"></dd>
                                    </div>
                                    <div class="rounded-xl border border-themed px-3 py-2.5">
                                        <dt class="text-xs text-muted" x-text="$t('certs.number')"></dt>
                                        <dd class="mt-0.5 text-sm font-medium text-heading" x-text="cert.certificate"></dd>
                                    </div>
                                    <div class="rounded-xl border border-themed px-3 py-2.5">
                                        <dt class="text-xs text-muted" x-text="$t('certs.issuedAt')"></dt>
                                        <dd class="mt-0.5 text-sm font-medium text-heading" x-text="$date(cert.issuedAt)"></dd>
                                    </div>
                                    <div class="rounded-xl border border-themed px-3 py-2.5">
                                        <dt class="text-xs text-muted" x-text="$t('certs.validUntil')"></dt>
                                        <dd class="mt-0.5 text-sm font-medium text-heading" x-text="$date(cert.validUntil)"></dd>
                                        <dd class="mt-0.5 text-xs text-muted"
                                            x-text="$q.daysUntil(cert.validUntil, now) < 0 ? $t('certs.expired') : $t('certs.daysLeft', { count: $q.daysUntil(cert.validUntil, now) })"></dd>
                                    </div>
                                </dl>
                            </div>
                        </div>

                        <div class="border-t border-themed bg-gray-50/60 px-6 py-5 dark:bg-white/[0.02]">
                            <h3 class="text-sm font-semibold text-heading" x-text="$t('certs.history')"></h3>
                            <div class="mt-4 overflow-x-auto">
                                <table class="w-full min-w-[520px] text-left text-sm">
                                    <thead>
                                        <tr class="border-b border-themed text-xs text-muted uppercase">
                                            <th class="py-2 pr-4 font-medium" x-text="$t('certs.date')"></th>
                                            <th class="py-2 pr-4 font-medium" x-text="$t('certs.kind')"></th>
                                            <th class="py-2 pr-4 font-medium" x-text="$t('certs.findings')"></th>
                                            <th class="py-2 font-medium" x-text="$t('certs.result')"></th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <template x-for="entry in [...cert.history].sort((a, b) => (a.at < b.at ? 1 : -1))" :key="entry.at">
                                            <tr class="border-b border-themed last:border-0">
                                                <td class="py-2.5 pr-4 text-body" x-text="$date(entry.at)"></td>
                                                <td class="py-2.5 pr-4">
                                                    <x-ui.badge color="'gray'">
                                                        <span x-text="$t('certKinds.' + entry.kind)"></span>
                                                    </x-ui.badge>
                                                </td>
                                                <td class="py-2.5 pr-4 text-body" x-text="$t('certs.findingCount', { count: entry.findings })"></td>
                                                <td class="py-2.5">
                                                    <template x-if="entry.result === 'recomendado'">
                                                        <x-ui.badge color="'success'" :dot="true">
                                                            <span x-text="$t('certResults.' + entry.result)"></span>
                                                        </x-ui.badge>
                                                    </template>
                                                    <template x-if="entry.result !== 'recomendado'">
                                                        <x-ui.badge color="'warning'" :dot="true">
                                                            <span x-text="$t('certResults.' + entry.result)"></span>
                                                        </x-ui.badge>
                                                    </template>
                                                </td>
                                            </tr>
                                        </template>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </article>
                </template>
            </div>
        </section>
    </div>

    @push('scripts')
        <script>
            function certificationsPage() {
                return {
                    now: new Date(),
                    get organization() { return $store.qms.organization; },
                    get certifications() { return $store.qms.certifications; },
                };
            }
        </script>
    @endpush
</x-layout.public>
