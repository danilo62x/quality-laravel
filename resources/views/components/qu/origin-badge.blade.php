@props(['origin' => "''"])
{{-- $origin é uma expressão Alpine. Porte de OriginBadge. --}}
<x-ui.badge color="'gray'" :iconExpr="'$q.ORIGIN_ICON[' . $origin . ']'"
    :iconNames="['clipboard-check', 'user', 'factory', 'truck', 'globe']">
    <span x-text="$t('origins.' + ({{ $origin }}))"></span>
</x-ui.badge>
