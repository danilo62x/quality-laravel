@props(['status' => "''"])
{{-- $status é uma expressão Alpine. Porte de NcStatusPill em components/qu/StatusPill.tsx. --}}
<x-ui.badge :color="'$q.NC_STATUS_COLOR[' . $status . ']'" :iconExpr="'$q.NC_STATUS_ICON[' . $status . ']'"
    :iconNames="['alert-circle', 'fishbone', 'clipboard-list', 'clock', 'check-circle']">
    <span x-text="$t('ncStatuses.' + ({{ $status }}))"></span>
</x-ui.badge>
