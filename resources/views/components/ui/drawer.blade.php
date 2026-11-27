@props([
    'open' => 'false',
    'close' => '',
    'title' => 'null',
    'subtitle' => 'null',
    'width' => 'max-w-lg',
])
{{-- Painel deslizante da direita — porte de components/ui/Drawer.tsx.
     $open/$title/$subtitle são expressões Alpine; $close é o corpo do @click
     de fechar. --}}
<div class="fixed inset-0 z-[70]" :class="({{ $open }}) ? '' : 'pointer-events-none'"
    @keydown.escape.window="if ({{ $open }}) { {{ $close }} }">
    <div class="absolute inset-0 bg-gray-900/50 transition-opacity"
        :class="({{ $open }}) ? 'opacity-100' : 'opacity-0'" @click="{{ $close }}"></div>
    <aside class="surface-card absolute top-0 right-0 flex h-full w-full {{ $width }} flex-col border-l shadow-theme-xl transition-transform duration-300"
        :class="({{ $open }}) ? 'translate-x-0' : 'translate-x-full'" role="dialog">
        <div class="flex items-start justify-between border-b border-themed px-5 py-4">
            <div class="min-w-0">
                <template x-if="{{ $title }}">
                    <h2 class="truncate text-lg font-semibold text-heading" x-text="{{ $title }}"></h2>
                </template>
                <template x-if="{{ $subtitle }}">
                    <p class="mt-0.5 truncate text-xs text-muted" x-text="{{ $subtitle }}"></p>
                </template>
            </div>
            <button type="button" @click="{{ $close }}" aria-label="Fechar"
                class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full text-muted hover:text-heading">
                <x-icon name="x" :size="20" />
            </button>
        </div>
        <div class="flex-1 overflow-y-auto px-5 py-4">{{ $slot }}</div>
        @isset($footer)
            <div class="border-t border-themed px-5 py-4">{{ $footer }}</div>
        @endisset
    </aside>
</div>
