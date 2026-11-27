@props(['category' => "''"])
{{-- $category é uma expressão Alpine. Porte de CauseBadge. --}}
<x-ui.badge color="'brand'" :iconExpr="'$q.CAUSE_ICON[' . $category . ']'"
    :iconNames="['list', 'wrench', 'users', 'package', 'target', 'globe']">
    <span x-text="$t('causes.' + ({{ $category }}))"></span>
</x-ui.badge>
