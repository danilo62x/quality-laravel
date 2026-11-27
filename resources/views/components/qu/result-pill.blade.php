@props(['result' => "''"])
{{-- $result é uma expressão Alpine. Porte de ResultPill. --}}
<x-ui.badge :color="'$q.RESULT_COLOR[' . $result . ']'" :iconExpr="'$q.RESULT_ICON[' . $result . ']'"
    :iconNames="['clock', 'check', 'x-circle', 'eye', 'minus']">
    <span x-text="$t('auditResults.' + ({{ $result }}))"></span>
</x-ui.badge>
