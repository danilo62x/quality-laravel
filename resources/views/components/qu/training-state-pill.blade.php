@props(['state' => "''"])
{{-- $state é uma expressão Alpine. Porte de TrainingStatePill. --}}
<x-ui.badge :color="'$q.TRAINING_COLOR[' . $state . ']'" :iconExpr="'$q.TRAINING_ICON[' . $state . ']'"
    :iconNames="['check-circle', 'clock', 'alert-triangle', 'minus']">
    <span x-text="$t('trainingStates.' + ({{ $state }}))"></span>
</x-ui.badge>
