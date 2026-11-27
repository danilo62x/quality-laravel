@props(['status' => "''"])
{{-- $status é uma expressão Alpine. Porte de DocStatusPill. --}}
<x-ui.badge :color="'$q.DOC_STATUS_COLOR[' . $status . ']'" :iconExpr="'$q.DOC_STATUS_ICON[' . $status . ']'"
    :iconNames="['edit', 'clock', 'file-check', 'archive']">
    <span x-text="$t('docStatuses.' + ({{ $status }}))"></span>
</x-ui.badge>
