@props(['state' => "''"])
{{-- $state é uma expressão Alpine. Porte de ReviewStatePill. --}}
<template x-if="({{ $state }}) === 'na'">
    <span class="text-xs text-muted">—</span>
</template>
<template x-if="({{ $state }}) !== 'na'">
    <x-ui.badge :color="'$q.REVIEW_COLOR[' . $state . ']'" :dot="true">
        <span x-text="$t('reviewStates.' + ({{ $state }}))"></span>
    </x-ui.badge>
</template>
