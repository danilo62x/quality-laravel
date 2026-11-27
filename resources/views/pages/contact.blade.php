{{-- Porte de src/pages/public/ContactPage.tsx. --}}
@php
    $subjects = ['supplier', 'audit', 'certificate', 'other'];
    $control = 'focus-ring w-full rounded-lg border border-themed bg-transparent px-3.5 py-2.5 text-sm text-body placeholder:text-muted disabled:opacity-50';
@endphp
<x-layout.public :pageTitle="$pageTitle ?? null">
    <div class="mx-auto max-w-7xl px-4 py-12 sm:px-6 lg:px-8 lg:py-16" x-data="contactPage()">
        <header class="max-w-2xl">
            <p class="text-xs font-semibold tracking-wider text-brand-500 uppercase" x-text="$t('contact.eyebrow')"></p>
            <h1 class="mt-2 text-title-sm font-bold text-heading sm:text-title-md" x-text="$t('contact.title')"></h1>
            <p class="mt-3 text-muted" x-text="$t('contact.subtitle')"></p>
        </header>

        <div class="mt-10 grid gap-8 lg:grid-cols-5">
            <div class="min-w-0 lg:col-span-3">
                <form class="surface-card space-y-5 rounded-2xl border border-themed p-6 shadow-theme-sm md:p-8" @submit.prevent="submit()">
                    <div class="grid gap-5 sm:grid-cols-2">
                        <div>
                            <label class="mb-1.5 block text-sm font-medium text-heading" for="ct-name" x-text="$t('contact.form.name')"></label>
                            <input id="ct-name" x-model="form.name" :placeholder="$t('contact.form.namePlaceholder')"
                                class="{{ $control }}" :class="touched && errors.name ? 'border-error-500' : ''" />
                            <template x-if="touched && errors.name"><p class="mt-1 text-xs text-error-500" x-text="errors.name"></p></template>
                        </div>
                        <div>
                            <label class="mb-1.5 block text-sm font-medium text-heading" for="ct-company" x-text="$t('contact.form.company')"></label>
                            <input id="ct-company" x-model="form.company" :placeholder="$t('contact.form.companyPlaceholder')"
                                class="{{ $control }}" :class="touched && errors.company ? 'border-error-500' : ''" />
                            <template x-if="touched && errors.company"><p class="mt-1 text-xs text-error-500" x-text="errors.company"></p></template>
                        </div>
                    </div>
                    <div class="grid gap-5 sm:grid-cols-2">
                        <div>
                            <label class="mb-1.5 block text-sm font-medium text-heading" for="ct-email" x-text="$t('contact.form.email')"></label>
                            <input id="ct-email" type="email" x-model="form.email" :placeholder="$t('contact.form.emailPlaceholder')"
                                class="{{ $control }}" :class="touched && errors.email ? 'border-error-500' : ''" />
                            <template x-if="touched && errors.email"><p class="mt-1 text-xs text-error-500" x-text="errors.email"></p></template>
                        </div>
                        <div>
                            <label class="mb-1.5 block text-sm font-medium text-heading" for="ct-subject" x-text="$t('contact.form.subject')"></label>
                            <select id="ct-subject" x-model="form.subject" class="{{ $control }}"
                                :class="touched && errors.subject ? 'border-error-500' : ''">
                                <option value="" x-text="$t('contact.form.subjectPlaceholder')"></option>
                                @foreach ($subjects as $s)
                                    <option value="{{ $s }}" x-text="$t('contact.subjects.{{ $s }}')"></option>
                                @endforeach
                            </select>
                            <template x-if="touched && errors.subject"><p class="mt-1 text-xs text-error-500" x-text="errors.subject"></p></template>
                        </div>
                    </div>
                    <div>
                        <label class="mb-1.5 block text-sm font-medium text-heading" for="ct-message" x-text="$t('contact.form.message')"></label>
                        <textarea id="ct-message" rows="5" x-model="form.message" :placeholder="$t('contact.form.messagePlaceholder')"
                            class="{{ $control }}" :class="touched && errors.message ? 'border-error-500' : ''"></textarea>
                        <template x-if="touched && errors.message"><p class="mt-1 text-xs text-error-500" x-text="errors.message"></p></template>
                    </div>
                    <label class="flex cursor-pointer items-center gap-2 text-sm text-body">
                        <input type="checkbox" x-model="form.accept" class="h-4 w-4 rounded border-themed accent-brand-500" />
                        <span x-text="$t('contact.form.accept')"></span>
                    </label>
                    <template x-if="touched && errors.accept"><p class="text-xs text-error-500" x-text="errors.accept"></p></template>
                    <button type="submit"
                        class="focus-ring flex h-11 w-full items-center justify-center gap-2 rounded-lg bg-brand-500 text-sm font-medium text-white transition hover:bg-brand-600">
                        <x-icon name="send" :size="16" />
                        <span x-text="$t('contact.form.submit')"></span>
                    </button>
                </form>
            </div>

            <aside class="min-w-0 space-y-5 lg:col-span-2">
                <div class="surface-card rounded-2xl border p-5">
                    <h2 class="text-sm font-semibold text-heading" x-text="$t('contact.channelsTitle')"></h2>
                    <ul class="mt-4 space-y-4">
                        <template x-for="c in channels" :key="c.labelKey">
                            <li class="flex gap-3">
                                <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-brand-50 text-brand-500 dark:bg-brand-500/15">
                                    <x-ui.icon-dyn expr="c.icon" :names="['mail', 'phone', 'map-pin']" :size="18" />
                                </span>
                                <div class="min-w-0">
                                    <p class="text-xs text-muted" x-text="$t(c.labelKey)"></p>
                                    <p class="text-sm font-medium break-words text-heading" x-text="c.value"></p>
                                </div>
                            </li>
                        </template>
                    </ul>
                </div>

                <div class="surface-card rounded-2xl border p-5">
                    <h2 class="text-sm font-semibold text-heading" x-text="$t('contact.orgTitle')"></h2>
                    <dl class="mt-4 space-y-3 text-sm">
                        <div>
                            <dt class="text-xs text-muted" x-text="$t('contact.orgName')"></dt>
                            <dd class="text-body" x-text="organization.name"></dd>
                        </div>
                        <div>
                            <dt class="text-xs text-muted" x-text="$t('contact.orgDoc')"></dt>
                            <dd class="text-body" x-text="organization.cnpj"></dd>
                        </div>
                        <div>
                            <dt class="text-xs text-muted" x-text="$t('contact.orgScope')"></dt>
                            <dd class="text-body" x-text="organization.scope"></dd>
                        </div>
                    </dl>
                </div>
            </aside>
        </div>
    </div>

    @push('scripts')
        <script>
            function contactPage() {
                return {
                    touched: false,
                    form: { name: '', company: '', email: '', subject: '', message: '', accept: false },
                    get organization() { return $store.qms.organization; },
                    get channels() {
                        return [
                            { icon: 'mail', labelKey: 'contact.channels.email', value: 'qualidade [arroba] conforme.com.br' },
                            { icon: 'phone', labelKey: 'contact.channels.phone', value: '(11) 4002-8922' },
                            { icon: 'map-pin', labelKey: 'contact.channels.address', value: this.organization.unit },
                        ];
                    },
                    get errors() {
                        const e = {};
                        if (this.form.name.trim().length < 3) e.name = $t('validation.min', { count: 3 });
                        if (!this.form.company.trim()) e.company = $t('validation.required');
                        if (!/^\S+@\S+\.\S+$/.test(this.form.email)) e.email = $t('validation.email');
                        if (!this.form.subject) e.subject = $t('validation.required');
                        if (this.form.message.trim().length < 10) e.message = $t('validation.min', { count: 10 });
                        if (!this.form.accept) e.accept = $t('validation.accept');
                        return e;
                    },
                    submit() {
                        this.touched = true;
                        if (Object.keys(this.errors).length > 0) return;
                        $store.ui.notifySuccess($t('contact.success'));
                        this.form = { name: '', company: '', email: '', subject: '', message: '', accept: false };
                        this.touched = false;
                    },
                };
            }
        </script>
    @endpush
</x-layout.public>
