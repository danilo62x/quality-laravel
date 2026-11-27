@props(['severity' => "''"])
{{-- $severity é uma expressão Alpine. Porte de SeverityPill. --}}
<x-ui.badge :color="'$q.SEVERITY_COLOR[' . $severity . ']'" :dot="true">
    <span x-text="$t('severities.' + ({{ $severity }}))"></span>
</x-ui.badge>
