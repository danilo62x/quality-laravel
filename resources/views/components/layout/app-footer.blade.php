{{-- Rodapé do SGQ — porte de components/layout/AppFooter.tsx. --}}
<footer class="surface-header border-t px-4 py-4 md:px-6 2xl:px-10">
    <div class="flex flex-col items-start justify-between gap-2 sm:flex-row sm:items-center">
        <p class="text-xs text-muted" x-text="'© {{ date('Y') }} ' + $t('brand') + '. ' + $t('landing.footer.rights')"></p>
        <div class="flex items-center gap-4 text-xs text-muted">
            <a href="{{ url('/politica') }}" class="hover:text-brand-500" x-text="$t('nav.policy')"></a>
            <a href="{{ url('/certificacoes') }}" class="hover:text-brand-500" x-text="$t('nav.certifications')"></a>
            <a href="{{ url('/reportar') }}" class="hover:text-brand-500" x-text="$t('nav.report')"></a>
        </div>
    </div>
</footer>
