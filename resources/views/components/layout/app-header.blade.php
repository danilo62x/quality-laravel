{{-- Topo do SGQ — porte de components/layout/AppHeader.tsx.
     As notificações do sino são ações atrasadas e documentos a revisar, saídas
     das mesmas consultas derivadas das telas — nunca uma lista fixa. --}}
<header x-data="{
        dropdownOpen: false,
        notifOpen: false,
        get alerts() {
            const now = new Date();
            const rows = [];
            for (const row of $q.pendingActions($store.qms.ncs, now).filter((r) => r.late).slice(0, 3)) {
                rows.push({
                    id: 'act-' + row.action.id,
                    text: row.nc.code + ' — ' + row.action.what,
                    hint: $t('actions.lateBy', { count: -row.daysLeft }),
                    to: '{{ url('/app/nao-conformidades') }}/' + row.nc.id,
                    tone: 'error',
                });
            }
            for (const doc of $q.docsToReview($store.qms.docs, now).slice(0, 2)) {
                rows.push({
                    id: 'doc-' + doc.id,
                    text: doc.code + ' — ' + doc.title,
                    hint: $t('docs.reviewDue'),
                    to: '{{ url('/app/documentos') }}',
                    tone: 'warning',
                });
            }
            return rows;
        },
        toggleSidebar() {
            if (window.innerWidth < 1024) $store.ui.toggleSidebarMobile();
            else $store.ui.toggleSidebar();
        },
    }"
    @click.outside="dropdownOpen = false; notifOpen = false"
    class="surface-header sticky top-0 z-30 flex w-full border-b">
    <div class="flex flex-grow items-center justify-between gap-4 px-4 py-3 md:px-6 2xl:px-10">
        <div class="flex items-center gap-3">
            <button type="button" @click="toggleSidebar()" :aria-label="$t('appNav.toggleSidebar')"
                class="flex h-10 w-10 items-center justify-center rounded-lg border border-themed text-muted hover:bg-gray-50 dark:hover:bg-gray-800">
                <x-icon name="menu" :size="20" />
            </button>

            <button type="button" @click="ncOpen = true"
                class="hidden h-10 items-center gap-2 rounded-lg bg-brand-500 px-4 text-sm font-medium text-white transition hover:bg-brand-600 sm:flex">
                <x-icon name="plus" :size="18" />
                <span x-text="$t('ncs.open')"></span>
            </button>
        </div>

        <div class="flex items-center gap-2">
            <x-ui.language-switcher />
            <button type="button" @click="$store.ui.toggleDarkMode()" :aria-label="$t('common.theme')"
                class="flex h-10 w-10 items-center justify-center rounded-full border border-themed text-muted hover:bg-gray-50 dark:hover:bg-gray-800">
                <x-ui.icon-dyn expr="$store.ui.darkMode ? 'sun' : 'moon'" :names="['sun', 'moon']" :size="18" />
            </button>

            <div class="relative">
                <button type="button" @click="notifOpen = !notifOpen; dropdownOpen = false"
                    :aria-label="$t('appNav.notifications')"
                    class="relative flex h-10 w-10 items-center justify-center rounded-full border border-themed text-muted hover:bg-gray-50 dark:hover:bg-gray-800">
                    <x-icon name="bell" :size="18" />
                    <template x-if="alerts.length > 0">
                        <span class="absolute top-1.5 right-1.5 flex h-2 w-2">
                            <span class="absolute inline-flex h-full w-full animate-ping rounded-full bg-error-400 opacity-75"></span>
                            <span class="relative inline-flex h-2 w-2 rounded-full bg-error-500"></span>
                        </span>
                    </template>
                </button>
                <div x-show="notifOpen" x-cloak
                    class="surface-card absolute right-0 mt-3 w-80 max-w-[calc(100vw-2rem)] rounded-xl border shadow-theme-lg">
                    <div class="flex items-center justify-between gap-2 border-b border-themed px-4 py-3">
                        <p class="text-sm font-semibold text-heading" x-text="$t('appNav.notifications')"></p>
                        <span class="text-xs text-muted" x-text="$t('appNav.alertCount', { count: alerts.length })"></span>
                    </div>
                    <template x-if="alerts.length === 0">
                        <p class="px-4 py-6 text-center text-sm text-muted" x-text="$t('appNav.noAlerts')"></p>
                    </template>
                    <template x-if="alerts.length > 0">
                        <ul class="max-h-72 divide-y divide-themed overflow-y-auto">
                            <template x-for="a in alerts" :key="a.id">
                                <li>
                                    <a :href="a.to" @click="notifOpen = false"
                                        class="flex gap-3 px-4 py-3 hover:bg-gray-50 dark:hover:bg-gray-800">
                                        <span class="mt-1.5 flex h-2 w-2 shrink-0 rounded-full"
                                            :class="a.tone === 'error' ? 'bg-error-500' : 'bg-warning-500'"></span>
                                        <span class="min-w-0 flex-1">
                                            <span class="block truncate text-sm font-medium text-heading" x-text="a.text"></span>
                                            <span class="block text-xs text-muted" x-text="a.hint"></span>
                                        </span>
                                    </a>
                                </li>
                            </template>
                        </ul>
                    </template>
                </div>
            </div>

            <div class="relative">
                <button type="button" class="ml-1 flex items-center gap-3"
                    @click="dropdownOpen = !dropdownOpen; notifOpen = false">
                    <span class="hidden text-right lg:block">
                        <span class="block text-sm font-medium text-heading"
                            x-text="$store.auth.user?.name || $t('common.guest')"></span>
                        <span class="block text-xs text-muted" x-text="$store.auth.user?.role || '—'"></span>
                    </span>
                    <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-brand-500 font-semibold text-white"
                        x-text="$store.auth.initials"></span>
                    <x-icon name="chevron-down" :size="16" class="text-muted" />
                </button>

                <div x-show="dropdownOpen" x-cloak class="surface-card absolute right-0 mt-3 w-56 rounded-xl border shadow-theme-lg">
                    <div class="border-b border-themed px-4 py-3">
                        <p class="truncate text-sm font-medium text-heading"
                            x-text="$store.auth.user?.name || $t('common.guest')"></p>
                        <p class="truncate text-xs text-muted" x-text="$store.auth.user?.email || ''"></p>
                    </div>
                    <ul class="py-1">
                        <li>
                            <a href="{{ url('/app/configuracoes') }}"
                                class="flex items-center gap-2 px-4 py-2 text-sm text-body hover:bg-gray-50 dark:hover:bg-gray-800">
                                <x-icon name="settings" :size="16" /> <span x-text="$t('appNav.settings')"></span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ url('/') }}"
                                class="flex items-center gap-2 px-4 py-2 text-sm text-body hover:bg-gray-50 dark:hover:bg-gray-800">
                                <x-icon name="globe" :size="16" /> <span x-text="$t('appNav.viewSite')"></span>
                            </a>
                        </li>
                    </ul>
                    <div class="border-t border-themed py-1">
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" @click="$store.auth.logout()"
                                class="flex w-full items-center gap-2 px-4 py-2 text-sm text-error-600 hover:bg-error-50 dark:hover:bg-error-500/10">
                                <x-icon name="logout" :size="16" /> <span x-text="$t('appNav.logout')"></span>
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</header>
