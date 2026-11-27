@props(['state' => "''"])
{{-- $state é uma expressão Alpine. Porte de IndicatorStatePill. --}}
<x-ui.badge :color="'$q.INDICATOR_COLOR[' . $state . ']'" :dot="true">
    <span x-text="$t('indicatorStates.' + ({{ $state }}))"></span>
</x-ui.badge>
