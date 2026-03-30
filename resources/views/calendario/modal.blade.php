@props(['modalKey', 'title', 'partial'])

<div x-cloak x-show="modals.{{ $modalKey }}.open" @keydown.escape.window="modals.{{ $modalKey }}.open=false"
     class="fixed inset-0 bg-black/40 z-50 flex items-center justify-center p-4">
  <div @click.away="modals.{{ $modalKey }}.open=false"
       class="w-full max-w-xl bg-white rounded-2xl shadow-xl overflow-hidden ring-1 ring-slate-200">
    <div class="h-1" :style="`background:${color}`"></div>

    <div class="p-5 space-y-4">
      <div class="flex items-center justify-between">
        <h3 class="text-lg font-bold text-slate-800">{{ $title }}</h3>
        <button @click="modals.{{ $modalKey }}.open=false" class="rounded-full p-1.5 text-slate-500 hover:bg-slate-100">
          <span class="material-icons">close</span>
        </button>
      </div>

      @include($partial)
    </div>
  </div>
</div>