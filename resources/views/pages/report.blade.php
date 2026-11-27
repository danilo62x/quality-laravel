{{-- Porte de src/pages/public/ReportPage.tsx. --}}
@php
    $severities = ['baixa', 'media', 'alta', 'critica'];
    $control = 'focus-ring w-full rounded-lg border bg-transparent px-3.5 py-2.5 text-sm text-body placeholder:text-muted disabled:opacity-50';
    $flowSteps = ['received', 'analysed', 'planned', 'verified'];
@endphp
<x-layout.public :pageTitle="$pageTitle ?? null">
    <div x-data="reportPage()">
        <template x-if="created">
            <div class="mx-auto max-w-2xl px-4 py-16 sm:px-6 lg:px-8">
                <div class="surface-card rounded-2xl border p-8 text-center shadow-theme-sm">
                    <span class="mx-auto flex h-16 w-16 items-center justify-center rounded-2xl bg-success-50 text-success-600 dark:bg-success-500/15">
                        <x-icon name="check-circle" :size="30" />
                    </span>
                    <h1 class="mt-6 text-xl font-bold text-heading" x-text="$t('report.successTitle')"></h1>
                    <p class="mt-2 text-sm text-muted" x-text="$t('report.successDesc', { code: created })"></p>
                    <p class="mt-4 rounded-xl border border-dashed border-themed px-4 py-3 text-sm text-body"
                        x-text="anonymous ? $t('report.successAnonymous') : $t('report.successIdentified')"></p>
                    <button type="button" @click="created = null; attachment = null"
                        class="focus-ring mt-6 inline-flex h-11 items-center gap-2 rounded-lg bg-brand-500 px-5 text-sm font-medium text-white transition hover:bg-brand-600">
                        <x-icon name="plus" :size="16" />
                        <span x-text="$t('report.another')"></span>
                    </button>
                </div>
            </div>
        </template>

        <template x-if="!created">
            <div class="mx-auto max-w-7xl px-4 py-12 sm:px-6 lg:px-8 lg:py-16">
                <header class="max-w-2xl">
                    <p class="text-xs font-semibold tracking-wider text-brand-500 uppercase" x-text="$t('report.eyebrow')"></p>
                    <h1 class="mt-2 text-title-sm font-bold text-heading sm:text-title-md" x-text="$t('report.pageTitle')"></h1>
                    <p class="mt-3 text-muted" x-text="$t('report.subtitle')"></p>
                </header>

                <div class="mt-10 grid gap-8 lg:grid-cols-5">
                    <div class="min-w-0 lg:col-span-3">
                        <form class="surface-card space-y-5 rounded-2xl border border-themed p-6 shadow-theme-sm md:p-8" @submit.prevent="submit()">
                            <div>
                                <label class="mb-1.5 block text-sm font-medium text-heading" for="rp-title" x-text="$t('report.form.title')"></label>
                                <input id="rp-title" x-model="form.title" :placeholder="$t('report.form.titlePlaceholder')"
                                    class="{{ $control }}" :class="touched && errors.title ? 'border-error-500' : 'border-themed'" />
                                <template x-if="touched && errors.title">
                                    <p class="mt-1 text-xs text-error-500" x-text="errors.title"></p>
                                </template>
                            </div>

                            <div>
                                <label class="mb-1.5 block text-sm font-medium text-heading" for="rp-desc" x-text="$t('report.form.description')"></label>
                                <textarea id="rp-desc" rows="5" x-model="form.description" :placeholder="$t('report.form.descriptionPlaceholder')"
                                    class="{{ $control }}" :class="touched && errors.description ? 'border-error-500' : 'border-themed'"></textarea>
                                <template x-if="touched && errors.description">
                                    <p class="mt-1 text-xs text-error-500" x-text="errors.description"></p>
                                </template>
                            </div>

                            <div class="grid gap-5 sm:grid-cols-2">
                                <div>
                                    <label class="mb-1.5 block text-sm font-medium text-heading" for="rp-process" x-text="$t('report.form.process')"></label>
                                    <select id="rp-process" x-model.number="form.processId" class="{{ $control }} border-themed">
                                        <template x-for="p in processes" :key="p.id">
                                            <option :value="p.id" x-text="p.name"></option>
                                        </template>
                                    </select>
                                </div>
                                <div>
                                    <label class="mb-1.5 block text-sm font-medium text-heading" for="rp-severity" x-text="$t('report.form.severity')"></label>
                                    <select id="rp-severity" x-model="form.severity" class="{{ $control }} border-themed">
                                        @foreach ($severities as $s)
                                            <option value="{{ $s }}" x-text="$t('severities.{{ $s }}')"></option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            <div>
                                <label class="mb-1.5 block text-sm font-medium text-heading" for="rp-location" x-text="$t('report.form.location')"></label>
                                <input id="rp-location" x-model="form.location" :placeholder="$t('report.form.locationPlaceholder')"
                                    class="{{ $control }}" :class="touched && errors.location ? 'border-error-500' : 'border-themed'" />
                                <template x-if="touched && errors.location">
                                    <p class="mt-1 text-xs text-error-500" x-text="errors.location"></p>
                                </template>
                            </div>

                            {{-- Anexo — a demonstração guarda apenas o nome do arquivo. --}}
                            <div>
                                <span class="mb-1.5 block text-sm font-medium text-heading" x-text="$t('report.form.attachment')"></span>
                                <label class="flex cursor-pointer flex-col items-center gap-2 rounded-xl border border-dashed border-themed px-4 py-6 text-center transition hover:border-brand-400">
                                    <x-icon name="paperclip" :size="20" class="text-brand-500" />
                                    <span class="text-sm text-body" x-text="attachment ?? $t('report.form.attachmentCta')"></span>
                                    <span class="text-xs text-muted" x-text="$t('report.form.attachmentHint')"></span>
                                    <input type="file" class="hidden" @change="attachment = $event.target.files?.[0]?.name ?? null" />
                                </label>
                                <template x-if="attachment">
                                    <button type="button" @click="attachment = null" class="mt-2 inline-flex items-center gap-1.5 text-xs font-medium text-error-500">
                                        <x-icon name="trash" :size="13" />
                                        <span x-text="$t('report.form.removeAttachment')"></span>
                                    </button>
                                </template>
                            </div>

                            {{-- Anonimato — quando ligado, o autor nem chega a ser gravado. --}}
                            <div class="rounded-xl border border-themed p-4">
                                <div class="flex items-start justify-between gap-4">
                                    <div class="min-w-0">
                                        <p class="text-sm font-medium text-heading" x-text="$t('report.form.anonymous')"></p>
                                        <p class="mt-0.5 text-xs text-muted" x-text="$t('report.form.anonymousHint')"></p>
                                    </div>
                                    <x-ui.switch-toggle checked="anonymous" change="anonymous = !anonymous" />
                                </div>

                                <template x-if="!anonymous">
                                    <div class="mt-4 grid gap-5 sm:grid-cols-2">
                                        <div>
                                            <label class="mb-1.5 block text-sm font-medium text-heading" for="rp-name" x-text="$t('report.form.name')"></label>
                                            <input id="rp-name" x-model="form.name" :placeholder="$t('report.form.namePlaceholder')" class="{{ $control }} border-themed" />
                                        </div>
                                        <div>
                                            <label class="mb-1.5 block text-sm font-medium text-heading" for="rp-email" x-text="$t('report.form.email')"></label>
                                            <input id="rp-email" type="email" x-model="form.email" :placeholder="$t('report.form.emailPlaceholder')" class="{{ $control }} border-themed" />
                                        </div>
                                    </div>
                                </template>
                            </div>

                            <button type="submit"
                                class="focus-ring flex h-11 w-full items-center justify-center gap-2 rounded-lg bg-brand-500 text-sm font-medium text-white transition hover:bg-brand-600">
                                <x-icon name="send" :size="16" />
                                <span x-text="$t('report.form.submit')"></span>
                            </button>
                        </form>
                    </div>

                    <aside class="min-w-0 space-y-5 lg:col-span-2">
                        <div class="surface-card rounded-2xl border p-5">
                            <h2 class="text-sm font-semibold text-heading" x-text="$t('report.side.flowTitle')"></h2>
                            <ol class="mt-4 space-y-4">
                                @foreach ($flowSteps as $index => $key)
                                    <li class="flex gap-3">
                                        <span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-brand-50 text-xs font-bold text-brand-600 dark:bg-brand-500/15 dark:text-brand-400">
                                            {{ $index + 1 }}
                                        </span>
                                        <p class="text-sm text-muted" x-text="$t('report.side.{{ $key }}')"></p>
                                    </li>
                                @endforeach
                            </ol>
                        </div>

                        <div class="surface-card rounded-2xl border p-5">
                            <h2 class="flex items-center gap-2 text-sm font-semibold text-heading">
                                <x-icon name="shield" :size="16" class="text-brand-500" />
                                <span x-text="$t('report.side.privacyTitle')"></span>
                            </h2>
                            <p class="mt-2 text-sm text-muted" x-text="$t('report.side.privacyDesc')"></p>
                        </div>

                        <div class="rounded-2xl border border-warning-200 bg-warning-50/60 p-5 dark:border-warning-500/30 dark:bg-warning-500/10">
                            <h2 class="flex items-center gap-2 text-sm font-semibold text-heading">
                                <x-icon name="alert-triangle" :size="16" class="text-warning-600" />
                                <span x-text="$t('report.side.urgentTitle')"></span>
                            </h2>
                            <p class="mt-2 text-sm text-muted" x-text="$t('report.side.urgentDesc')"></p>
                        </div>
                    </aside>
                </div>
            </div>
        </template>
    </div>

    @push('scripts')
        <script>
            function reportPage() {
                return {
                    anonymous: false,
                    attachment: null,
                    created: null,
                    touched: false,
                    form: { title: '', description: '', processId: $store.qms.processes[0]?.id ?? 1, severity: 'media', location: '', name: '', email: '' },
                    dueBySeverity: { critica: 15, alta: 30, media: 45, baixa: 60 },
                    get processes() { return $store.qms.processes; },
                    get errors() {
                        const e = {};
                        if (this.form.title.trim().length < 5) e.title = $t('validation.min', { count: 5 });
                        if (this.form.description.trim().length < 20) e.description = $t('validation.min', { count: 20 });
                        if (this.form.location.trim().length < 3) e.location = $t('validation.min', { count: 3 });
                        return e;
                    },
                    submit() {
                        this.touched = true;
                        if (Object.keys(this.errors).length > 0) return;
                        const description = this.form.description + (this.attachment ? '\n\n' + $t('report.attached', { file: this.attachment }) : '');
                        const nc = $store.qms.openNc({
                            title: this.form.title,
                            description,
                            processId: this.form.processId,
                            origin: 'publico',
                            severity: this.form.severity,
                            location: this.form.location,
                            evidence: this.attachment ?? $t('report.noAttachment'),
                            openedById: null,
                            anonymous: this.anonymous,
                            dueInDays: this.dueBySeverity[this.form.severity],
                        });
                        $store.ui.notifySuccess($t('report.success', { code: nc.code }));
                        this.created = nc.code;
                        this.form = { title: '', description: '', processId: $store.qms.processes[0]?.id ?? 1, severity: 'media', location: '', name: '', email: '' };
                        this.touched = false;
                    },
                };
            }
        </script>
    @endpush
</x-layout.public>
