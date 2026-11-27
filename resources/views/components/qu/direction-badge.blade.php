@props(['direction' => "''"])
{{-- $direction é uma expressão Alpine. Deixa explícito de que lado da meta o
     indicador está bem. Porte de DirectionBadge. --}}
<span class="inline-flex items-center gap-1.5 rounded-full bg-gray-100 px-2.5 py-1 text-xs font-medium text-gray-700 dark:bg-gray-800 dark:text-gray-300">
    <x-ui.icon-dyn expr="({{ $direction }}) === 'maior-melhor' ? 'trending-up' : 'trending-down'"
        :names="['trending-up', 'trending-down']" :size="12" :strokeWidth="2.2" />
    <span x-text="$t('directions.' + ({{ $direction }}))"></span>
</span>
