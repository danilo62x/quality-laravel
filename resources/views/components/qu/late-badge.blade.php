@props(['days' => '0'])
{{-- $days é uma expressão Alpine. Ação atrasada — o número de dias faz parte
     do aviso. Porte de LateBadge. --}}
<span class="inline-flex items-center gap-1.5 rounded-full bg-error-50 px-2.5 py-1 text-xs font-medium text-error-600 dark:bg-error-500/15 dark:text-error-500">
    <x-icon name="alert-triangle" :size="12" :strokeWidth="2.2" />
    <span x-text="$t('actions.lateBy', { count: ({{ $days }}) })"></span>
</span>
