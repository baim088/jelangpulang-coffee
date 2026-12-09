@php
    $items = [
        [
            'key' => 'success',
            'ms' => 4000,
            'role' => 'status',
            'bg' => 'bg-success',
            'label' => 'Tutup notifikasi sukses',
        ],
        [
            'key' => 'error',
            'ms' => 5000,
            'role' => 'alert',
            'bg' => 'bg-danger',
            'label' => 'Tutup pesan galat',
        ],
    ];
@endphp

@foreach($items as $item)
    @if(session($item['key']))
        <div x-data="{
                show: true,
                timer: null,
                start() {
                    clearTimeout(this.timer);
                    this.timer = setTimeout(() => this.show = false, {{ $item['ms'] }});
                },
                pause() { clearTimeout(this.timer); }
             }"
             x-init="start()"
             @mouseenter="pause()"
             @mouseleave="start()"
             x-show="show"
             x-transition:leave="transition ease-in duration-150"
             x-transition:leave-start="opacity-100"
             x-transition:leave-end="opacity-0"
             role="{{ $item['role'] }}"
             @if($item['role'] === 'status') aria-live="polite" @endif
             class="p-3.5 pl-4 rounded-card {{ $item['bg'] }} text-surface shadow-dropdown flex items-center justify-between gap-3 text-sm font-medium pointer-events-auto">
            <div class="flex items-center gap-2.5 min-w-0">
                @if($item['key'] === 'success')
                    <svg class="w-5 h-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <circle cx="12" cy="12" r="10" />
                        <path d="m9 12 2 2 4-4" />
                    </svg>
                @else
                    <svg class="w-5 h-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <circle cx="12" cy="12" r="10" />
                        <line x1="12" x2="12" y1="8" y2="12" />
                        <line x1="12" x2="12.01" y1="16" y2="16" />
                    </svg>
                @endif
                <span class="flex-1">{{ session($item['key']) }}</span>
            </div>
            <button type="button"
                    @click="show = false"
                    aria-label="{{ $item['label'] }}"
                    class="min-h-11 min-w-11 -mr-1.5 inline-flex items-center justify-center rounded-full hover:bg-coffee-950/15 transition-colors shrink-0">
                <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M18 6 6 18" />
                    <path d="m6 6 12 12" />
                </svg>
            </button>
        </div>
    @endif
@endforeach
