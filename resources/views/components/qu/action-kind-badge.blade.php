@props(['kind' => "''"])
{{-- $kind é uma expressão Alpine. Porte de ActionKindBadge. --}}
<x-ui.badge :color="'$q.ACTION_KIND_COLOR[' . $kind . ']'" variant="soft">
    <span x-text="$t('actionKinds.' + ({{ $kind }}))"></span>
</x-ui.badge>
