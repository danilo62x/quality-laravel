{{-- Porte de src/pages/app/SettingsPage.tsx. --}}
@php
    $crumbs = [
        ['expr' => "\$t('brand')", 'href' => url('/app'), 'icon' => 'shield-check'],
        ['expr' => "\$t('settings.pageTitle')"],
    ];
    $tabs = [
        ['label' => "\$t('settings.tabs.profile')", 'icon' => 'user'],
        ['label' => "\$t('settings.tabs.organization')", 'icon' => 'building'],
        ['label' => "\$t('settings.tabs.processes')", 'icon' => 'factory'],
        ['label' => "\$t('settings.tabs.standards')", 'icon' => 'book'],
        ['label' => "\$t('settings.tabs.appearance')", 'icon' => 'sliders'],
    ];
    $iconChoices = ['factory', 'briefcase', 'truck', 'wrench', 'shield-check', 'users', 'package', 'sliders'];
    $processIconNames = ['briefcase', 'sliders', 'truck', 'factory', 'shield-check', 'wrench', 'package', 'users'];
    $control = 'focus-ring w-full rounded-lg border border-themed bg-transparent px-3.5 py-2.5 text-sm text-body placeholder:text-muted';
@endphp
<x-layout.app :pageTitle="$pageTitle ?? null">
    <div x-data="settingsPage()">
        <x-app.page-header title="$t('settings.pageTitle')" subtitle="$t('settings.pageSubtitle')" :crumbs="$crumbs" />

        <x-ui.tabs :tabs="$tabs" model="tab" />

        {{-- ---- Aba: perfil ---- --}}
        <div x-show="tab === 0" class="mt-6">
            <div class="surface-card max-w-2xl rounded-2xl border p-6">
                <div class="flex items-center gap-4">
                    <span class="flex h-16 w-16 items-center justify-center rounded-2xl bg-brand-500 text-xl font-bold text-white" x-text="initials"></span>
                    <div class="min-w-0">
                        <p class="text-lg font-semibold text-heading" x-text="$store.auth.user?.name ?? $t('common.guest')"></p>
                        <p class="truncate text-sm text-muted" x-text="$store.auth.user?.email ?? ''"></p>
                    </div>
                </div>

                <div class="mt-6 grid gap-4 sm:grid-cols-2">
                    <div>
                        <label class="mb-1.5 block text-sm font-medium text-heading" for="profile-name" x-text="$t('settings.name')"></label>
                        <input id="profile-name" x-model="profile.name" class="{{ $control }}" />
                    </div>
                    <div>
                        <label class="mb-1.5 block text-sm font-medium text-heading" for="profile-email" x-text="$t('settings.email')"></label>
                        <input id="profile-email" type="email" x-model="profile.email" class="{{ $control }}" />
                    </div>
                    <div class="sm:col-span-2">
                        <label class="mb-1.5 block text-sm font-medium text-heading" for="profile-role" x-text="$t('settings.role')"></label>
                        <input id="profile-role" x-model="profile.role" class="{{ $control }}" />
                    </div>
                </div>

                <button type="button" @click="saveProfile()"
                    class="focus-ring mt-6 inline-flex h-11 items-center gap-2 rounded-lg bg-brand-500 px-5 text-sm font-medium text-white transition hover:bg-brand-600">
                    <x-icon name="check" :size="16" />
                    <span x-text="$t('common.save')"></span>
                </button>
            </div>
        </div>

        {{-- ---- Aba: organização ---- --}}
        <div x-show="tab === 1" class="mt-6">
            <div class="surface-card max-w-3xl rounded-2xl border p-6">
                <div class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <label class="mb-1.5 block text-sm font-medium text-heading" for="org-name" x-text="$t('settings.orgName')"></label>
                        <input id="org-name" x-model="org.name" class="{{ $control }}" />
                    </div>
                    <div>
                        <label class="mb-1.5 block text-sm font-medium text-heading" for="org-doc" x-text="$t('settings.orgDoc')"></label>
                        <input id="org-doc" x-model="org.cnpj" class="{{ $control }}" />
                    </div>
                    <div>
                        <label class="mb-1.5 block text-sm font-medium text-heading" for="org-site" x-text="$t('settings.orgSite')"></label>
                        <input id="org-site" x-model="org.site" class="{{ $control }}" />
                    </div>
                    <div>
                        <label class="mb-1.5 block text-sm font-medium text-heading" for="org-unit" x-text="$t('settings.orgUnit')"></label>
                        <input id="org-unit" x-model="org.unit" class="{{ $control }}" />
                    </div>
                    <div class="sm:col-span-2">
                        <label class="mb-1.5 block text-sm font-medium text-heading" for="org-scope" x-text="$t('settings.orgScope')"></label>
                        <textarea id="org-scope" rows="3" x-model="org.scope" class="{{ $control }}"></textarea>
                    </div>
                    <div>
                        <label class="mb-1.5 block text-sm font-medium text-heading" for="org-policy" x-text="$t('settings.policyVersion')"></label>
                        <input id="org-policy" x-model="org.policyVersion" class="{{ $control }}" />
                    </div>
                    <div>
                        <label class="mb-1.5 block text-sm font-medium text-heading" for="org-lead" x-text="$t('settings.qualityLead')"></label>
                        <select id="org-lead" x-model.number="org.qualityLeadId" class="{{ $control }}">
                            <template x-for="p in people" :key="p.id">
                                <option :value="p.id" x-text="p.name"></option>
                            </template>
                        </select>
                    </div>
                </div>

                <button type="button" @click="saveOrg()"
                    class="focus-ring mt-6 inline-flex h-11 items-center gap-2 rounded-lg bg-brand-500 px-5 text-sm font-medium text-white transition hover:bg-brand-600">
                    <x-icon name="check" :size="16" />
                    <span x-text="$t('common.save')"></span>
                </button>
            </div>
        </div>

        {{-- ---- Aba: processos ---- --}}
        <div x-show="tab === 2" class="mt-6 space-y-6">
            <div class="surface-card rounded-2xl border p-5">
                <h3 class="text-sm font-semibold text-heading" x-text="$t('settings.newProcess')"></h3>
                <div class="mt-4 grid gap-4 sm:grid-cols-3">
                    <div class="sm:col-span-1">
                        <label class="mb-1.5 block text-xs font-medium text-muted" for="proc-name" x-text="$t('settings.processName')"></label>
                        <input id="proc-name" x-model="newProcess.name" :placeholder="$t('settings.processPlaceholder')" class="{{ $control }}" />
                    </div>
                    <div>
                        <label class="mb-1.5 block text-xs font-medium text-muted" for="proc-owner" x-text="$t('settings.processOwner')"></label>
                        <select id="proc-owner" x-model.number="newProcess.ownerId" class="{{ $control }}">
                            <template x-for="p in people" :key="p.id">
                                <option :value="p.id" x-text="p.name"></option>
                            </template>
                        </select>
                    </div>
                    <div>
                        <label class="mb-1.5 block text-xs font-medium text-muted" for="proc-icon" x-text="$t('settings.processIcon')"></label>
                        <select id="proc-icon" x-model="newProcess.icon" class="{{ $control }}">
                            @foreach ($iconChoices as $icon)
                                <option value="{{ $icon }}">{{ $icon }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <button type="button" :disabled="newProcess.name.trim().length < 3" @click="addProcess()"
                    class="focus-ring mt-4 inline-flex h-10 items-center gap-2 rounded-lg bg-brand-500 px-4 text-sm font-medium text-white transition hover:bg-brand-600 disabled:opacity-50">
                    <x-icon name="plus" :size="16" />
                    <span x-text="$t('settings.addProcess')"></span>
                </button>
            </div>

            <ul class="grid gap-4 md:grid-cols-2">
                <template x-for="process in processes" :key="process.id">
                    <li class="surface-card rounded-2xl border p-5">
                        <div class="flex items-start justify-between gap-3">
                            <div class="flex min-w-0 items-start gap-3">
                                <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl"
                                    :style="`background-color: ${process.color}1f; color: ${process.color}`">
                                    <x-ui.icon-dyn expr="process.icon" :names="$processIconNames" :size="18" />
                                </span>
                                <div class="min-w-0">
                                    <p class="text-sm font-semibold text-heading" x-text="process.name"></p>
                                    <p class="mt-0.5 text-xs text-muted" x-text="process.slug"></p>
                                </div>
                            </div>
                            <button type="button" @click="removeProcess(process)" :aria-label="$t('common.delete')"
                                class="focus-ring flex h-9 w-9 shrink-0 items-center justify-center rounded-lg border border-themed text-muted transition hover:text-error-500">
                                <x-icon name="trash" :size="14" />
                            </button>
                        </div>

                        <label class="mt-4 mb-1.5 block text-xs font-medium text-muted" :for="'owner-' + process.id" x-text="$t('settings.processOwner')"></label>
                        <div class="flex items-center gap-2">
                            <x-ui.avatar src="$q.personById(people, process.ownerId)?.avatar ?? null" name="$q.personById(people, process.ownerId)?.name ?? ''" size="sm" />
                            <select :id="'owner-' + process.id" x-model.number="process.ownerId" @change="$store.qms.updateProcess(process.id, { ownerId: process.ownerId })"
                                class="{{ $control }}">
                                <template x-for="p in people" :key="p.id">
                                    <option :value="p.id" x-text="p.name"></option>
                                </template>
                            </select>
                        </div>
                    </li>
                </template>
            </ul>
        </div>

        {{-- ---- Aba: normas ---- --}}
        <div x-show="tab === 3" class="mt-6 space-y-4">
            <template x-for="standard in standards" :key="standard.id">
                <div class="surface-card rounded-2xl border p-5">
                    <div class="flex flex-wrap items-center gap-3">
                        <span class="flex h-11 w-11 items-center justify-center rounded-xl bg-brand-50 text-brand-500 dark:bg-brand-500/15">
                            <x-icon name="book" :size="20" />
                        </span>
                        <div class="min-w-0">
                            <h3 class="text-sm font-semibold text-heading" x-text="standard.code"></h3>
                            <p class="text-xs text-muted" x-text="standard.name"></p>
                        </div>
                        <x-ui.badge color="'gray'">
                            <span x-text="$t('settings.clauseCount', { count: standard.clauses.length })"></span>
                        </x-ui.badge>
                    </div>
                    <div class="mt-4 flex flex-wrap gap-2">
                        <template x-for="clause in standard.clauses" :key="clause.code">
                            <span :title="clause.title" class="inline-flex items-center gap-1.5 rounded-lg border border-themed px-2.5 py-1 text-xs text-muted">
                                <span class="font-semibold text-body" x-text="clause.code"></span>
                                <span class="hidden max-w-[12rem] truncate sm:inline" x-text="clause.title"></span>
                            </span>
                        </template>
                    </div>
                </div>
            </template>
        </div>

        {{-- ---- Aba: aparência ---- --}}
        <div x-show="tab === 4" class="mt-6 max-w-2xl space-y-6">
            <div class="surface-card rounded-2xl border p-5">
                <div class="flex items-start justify-between gap-4">
                    <div class="min-w-0">
                        <h3 class="text-sm font-semibold text-heading" x-text="$t('settings.darkMode')"></h3>
                        <p class="mt-0.5 text-xs text-muted" x-text="$t('settings.darkModeHint')"></p>
                    </div>
                    <x-ui.switch-toggle checked="$store.ui.darkMode" change="$store.ui.toggleDarkMode()" />
                </div>
            </div>

            <div class="surface-card rounded-2xl border p-5">
                <h3 class="text-sm font-semibold text-heading" x-text="$t('settings.language')"></h3>
                <p class="mt-0.5 text-xs text-muted" x-text="$t('settings.languageHint')"></p>
                <div class="mt-4 grid gap-2 sm:grid-cols-3">
                    <template x-for="lang in $store.ui.languages" :key="lang.code">
                        <button type="button" @click="$store.ui.setLang(lang.code)" :aria-pressed="$store.ui.lang === lang.code"
                            class="flex items-center gap-2 rounded-lg border px-3 py-2.5 text-sm font-medium transition"
                            :class="$store.ui.lang === lang.code
                                ? 'border-brand-500 bg-brand-50 text-brand-600 dark:bg-brand-500/15 dark:text-brand-400'
                                : 'border-themed text-body hover:text-heading'">
                            <span aria-hidden x-text="lang.flag"></span>
                            <span x-text="lang.label"></span>
                        </button>
                    </template>
                </div>
            </div>

            <div class="rounded-2xl border border-error-200 p-5 dark:border-error-500/30">
                <h3 class="text-sm font-semibold text-heading" x-text="$t('settings.resetTitle')"></h3>
                <p class="mt-0.5 text-xs text-muted" x-text="$t('settings.resetHint')"></p>
                <button type="button" @click="$store.qms.reset(); $store.ui.notifyWarning($t('settings.resetDone'))"
                    class="focus-ring mt-4 inline-flex h-10 items-center gap-2 rounded-lg border border-error-300 px-4 text-sm font-medium text-error-600 transition hover:bg-error-50 dark:border-error-500/40 dark:text-error-500 dark:hover:bg-error-500/10">
                    <x-icon name="refresh-cw" :size="16" />
                    <span x-text="$t('settings.reset')"></span>
                </button>
            </div>

            <div class="surface-card rounded-2xl border p-5">
                <h3 class="text-sm font-semibold text-heading" x-text="$t('settings.rolesTitle')"></h3>
                <ul class="mt-4 space-y-2">
                    <template x-for="role in roles" :key="role.id">
                        <li class="flex items-center justify-between gap-3 rounded-lg border border-themed px-3 py-2">
                            <span class="text-sm text-body" x-text="role.name"></span>
                            <span class="text-xs text-muted" x-text="$t('trainings.headcount', { count: people.filter((p) => p.roleId === role.id).length })"></span>
                        </li>
                    </template>
                </ul>
                <p class="mt-3 text-xs text-muted" x-text="$t('settings.rolesHint', { role: $q.roleById(roles, 1)?.name ?? '' })"></p>
            </div>
        </div>
    </div>

    @push('scripts')
        <script>
            function settingsPage() {
                return {
                    tab: 0,
                    profile: { name: $store.auth.user?.name ?? '', email: $store.auth.user?.email ?? '', role: $store.auth.user?.role ?? '' },
                    org: { ...$store.qms.organization },
                    newProcess: { name: '', ownerId: $store.qms.people[0]?.id ?? 1, icon: 'factory' },
                    get people() { return $store.qms.people; },
                    get processes() { return $store.qms.processes; },
                    get roles() { return $store.qms.roles; },
                    get standards() { return $store.qms.standards; },
                    get initials() {
                        const name = $store.auth.user?.name ?? '?';
                        return name.split(' ').slice(0, 2).map((w) => (w[0] || '').toUpperCase()).join('');
                    },
                    saveProfile() {
                        $store.auth.updateProfile(this.profile);
                        $store.ui.notifySuccess($t('settings.savedProfile'));
                    },
                    saveOrg() {
                        $store.qms.updateOrganization(this.org);
                        $store.ui.notifySuccess($t('settings.savedOrg'));
                    },
                    addProcess() {
                        if (this.newProcess.name.trim().length < 3) return;
                        $store.qms.addProcess({
                            name: this.newProcess.name.trim(),
                            ownerId: this.newProcess.ownerId,
                            color: '#465fff',
                            icon: this.newProcess.icon,
                            description: '',
                        });
                        $store.ui.notifySuccess($t('settings.processAdded'));
                        this.newProcess = { name: '', ownerId: $store.qms.people[0]?.id ?? 1, icon: 'factory' };
                    },
                    removeProcess(process) {
                        $store.qms.removeProcess(process.id);
                        $store.ui.notifyWarning($t('settings.processRemoved'));
                    },
                };
            }
        </script>
    @endpush
</x-layout.app>
