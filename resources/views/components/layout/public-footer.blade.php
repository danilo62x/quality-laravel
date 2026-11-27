{{-- Rodapé do site público — porte de components/layout/PublicFooter.tsx. --}}
<footer class="surface-card border-t border-themed" x-data="{ get certifications() { return $store.qms.certifications } }">
    <div class="mx-auto max-w-7xl px-4 py-12 sm:px-6 lg:px-8">
        <div class="flex flex-col items-start justify-between gap-8 lg:flex-row">
            <div class="max-w-sm min-w-0">
                <a href="{{ url('/') }}" class="flex items-center gap-2.5">
                    <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-brand-500 text-white">
                        <x-icon name="shield-check" :size="18" />
                    </span>
                    <span class="text-lg font-bold text-heading" x-text="$t('brand')"></span>
                </a>
                <p class="mt-4 text-sm text-muted" x-text="$t('landing.footer.tagline')"></p>
                <p class="mt-3 text-xs text-muted"
                    x-text="$store.qms.organization.name + ' · ' + $store.qms.organization.unit"></p>
            </div>
            <div class="flex min-w-0 flex-wrap gap-x-10 gap-y-2 text-sm">
                <a href="{{ url('/') }}" class="text-muted transition hover:text-brand-600" x-text="$t('nav.home')"></a>
                <a href="{{ url('/certificacoes') }}" class="text-muted transition hover:text-brand-600" x-text="$t('nav.certifications')"></a>
                <a href="{{ url('/politica') }}" class="text-muted transition hover:text-brand-600" x-text="$t('nav.policy')"></a>
                <a href="{{ url('/reportar') }}" class="text-muted transition hover:text-brand-600" x-text="$t('nav.report')"></a>
                <a href="{{ url('/contato') }}" class="text-muted transition hover:text-brand-600" x-text="$t('nav.contact')"></a>
            </div>
        </div>

        <div class="mt-8 flex flex-wrap gap-2">
            <template x-for="c in certifications" :key="c.id">
                <span class="inline-flex items-center gap-1.5 rounded-full border border-themed px-3 py-1 text-xs text-muted">
                    <x-icon name="award" :size="13" class="text-brand-500" />
                    <span x-text="c.standard"></span>
                </span>
            </template>
        </div>

        <div class="mt-10 flex flex-col items-center justify-between gap-4 border-t border-themed pt-6 sm:flex-row">
            <p class="text-xs text-muted" x-text="'© {{ date('Y') }} ' + $t('brand') + '. ' + $t('landing.footer.rights')"></p>
            <div class="flex items-center gap-3">
                @foreach (['linkedin', 'globe', 'mail'] as $social)
                    <a href="#" aria-label="{{ $social }}"
                        class="flex h-9 w-9 items-center justify-center rounded-full border border-themed text-muted transition hover:text-brand-500">
                        <x-icon :name="$social" :size="16" />
                    </a>
                @endforeach
            </div>
        </div>
    </div>
</footer>
