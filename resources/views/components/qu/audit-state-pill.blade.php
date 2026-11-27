@props(['state' => "''"])
{{-- $state é uma expressão Alpine. Porte de AuditStatePill. --}}
<x-ui.badge :color="'$q.AUDIT_STATE_COLOR[' . $state . ']'" :dot="true">
    <span x-text="$t('auditStates.' + ({{ $state }}))"></span>
</x-ui.badge>
