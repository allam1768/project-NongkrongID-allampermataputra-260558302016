<div
    x-data="{
        viewport: 'desktop',
        frameLoading: true,
        reloadFrame() {
            this.frameLoading = true;
            if (this.$refs.roleFrame) {
                this.$refs.roleFrame.src = this.$refs.roleFrame.src;
            }
        }
    }"
    class="min-h-screen lg:h-screen lg:overflow-hidden bg-slate-50 flex flex-col lg:flex-row font-sans"
>
    {{-- Admin Sidebar (Tetap Permanen) --}}
    @include('livewire.admin.partials.sidebar')

    {{-- Right Content Area: Mini-Window Viewer --}}
    <main class="flex-1 p-3 sm:p-4 lg:p-6 flex flex-col min-h-0 lg:h-screen overflow-hidden gap-3">
        {{-- Top Strip: Title & Quick Role Switcher --}}
        <div class="flex flex-col xl:flex-row xl:items-center justify-between gap-2.5 shrink-0">
            <div class="min-w-0">
                <div class="flex items-center gap-2 mb-0.5">
                    <span class="inline-flex items-center px-2 py-0.5 rounded-md text-[10px] font-black uppercase tracking-wider bg-brand-blue text-white">
                        Mini Window
                    </span>
                    <span class="text-xs text-slate-500 font-semibold truncate">
                        {{ $activeMeta['badge'] }}
                    </span>
                </div>
                <h1 class="text-lg sm:text-xl font-black text-slate-900 tracking-tight truncate">
                    {{ $activeMeta['title'] }}
                </h1>
            </div>

            {{-- Quick Role Switch Tabs --}}
            <div class="inline-flex p-1 bg-white border border-slate-200 rounded-2xl shadow-2xs overflow-x-auto max-w-full shrink-0">
                @foreach ($roles as $key => $meta)
                    <a
                        href="{{ route('admin.workspace', ['role' => $key]) }}"
                        wire:navigate
                        @class([
                            'px-3 py-1.5 rounded-xl text-xs font-bold transition flex items-center gap-1.5 shrink-0 whitespace-nowrap',
                            'bg-brand-blue text-white shadow-xs' => $role === $key,
                            'text-slate-600 hover:text-slate-900 hover:bg-slate-50' => $role !== $key,
                        ])
                    >
                        <x-icon :name="$meta['icon']" class="w-3.5 h-3.5 shrink-0" />
                        <span>{{ $meta['title'] }}</span>
                    </a>
                @endforeach
            </div>
        </div>

        {{-- Embedded Mini-Window Container --}}
        <div class="flex-1 flex flex-col bg-white rounded-2xl border-2 border-slate-200 shadow-lg overflow-hidden min-h-[75dvh] lg:min-h-0">
            {{-- Mini-Window Chrome Bar --}}
            <div class="h-11 px-3 sm:px-4 bg-slate-100/90 border-b border-slate-200 flex items-center justify-between gap-2 sm:gap-3 shrink-0">
                {{-- Left: Window Dots & Active Role Indicator --}}
                <div class="flex items-center gap-2.5 min-w-0">
                    <div class="flex items-center gap-1.5 shrink-0" aria-hidden="true">
                        <span class="w-2.5 h-2.5 rounded-full bg-rose-400"></span>
                        <span class="w-2.5 h-2.5 rounded-full bg-amber-400"></span>
                        <span class="w-2.5 h-2.5 rounded-full bg-emerald-400"></span>
                    </div>
                    <span class="text-[11px] font-bold text-slate-600 truncate hidden sm:inline">
                        {{ $activeMeta['badge'] }}
                    </span>
                </div>

                {{-- Center: Address Bar Pill --}}
                <div class="hidden md:flex items-center gap-2 px-3 py-1 rounded-lg bg-white border border-slate-200 text-[11px] font-mono text-slate-600 max-w-xs lg:max-w-sm truncate">
                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 shrink-0"></span>
                    <span class="truncate">{{ $activeMeta['path'] }}</span>
                </div>

                {{-- Right: Viewport Toggle, Reload & Open Full Window --}}
                <div class="flex items-center gap-1.5 shrink-0">
                    <div class="hidden sm:inline-flex p-0.5 bg-white border border-slate-200 rounded-lg text-[11px] font-bold">
                        <button
                            type="button"
                            @click="viewport = 'desktop'"
                            :class="viewport === 'desktop' ? 'bg-slate-900 text-white' : 'text-slate-600 hover:text-slate-900'"
                            class="px-2 py-1 rounded-md transition cursor-pointer flex items-center gap-1"
                            title="Tampilan Lebar Penuh"
                        >
                            <x-icon name="monitor" class="w-3 h-3" />
                            <span>Desktop</span>
                        </button>
                        <button
                            type="button"
                            @click="viewport = 'mobile'"
                            :class="viewport === 'mobile' ? 'bg-slate-900 text-white' : 'text-slate-600 hover:text-slate-900'"
                            class="px-2 py-1 rounded-md transition cursor-pointer flex items-center gap-1"
                            title="Pratinjau Ukuran HP"
                        >
                            <x-icon name="smartphone" class="w-3 h-3" />
                            <span>HP</span>
                        </button>
                    </div>

                    <button
                        type="button"
                        @click="reloadFrame()"
                        class="h-7 px-2.5 rounded-lg bg-white hover:bg-slate-50 border border-slate-200 text-slate-700 text-[11px] font-bold transition flex items-center gap-1 cursor-pointer active:scale-95"
                        title="Muat Ulang Jendela"
                    >
                        <x-icon name="refresh" class="w-3 h-3" />
                        <span class="hidden sm:inline">Refresh</span>
                    </button>

                    <a
                        href="{{ $standaloneUrl }}"
                        target="_blank"
                        rel="noopener"
                        class="h-7 px-2.5 rounded-lg bg-white hover:bg-slate-50 border border-slate-200 text-brand-blue text-[11px] font-bold transition flex items-center gap-1"
                        title="Buka di Tab Baru"
                    >
                        <span class="hidden sm:inline">Buka Penuh</span>
                        <x-icon name="arrow-right" class="w-3 h-3" />
                    </a>
                </div>
            </div>

            {{-- Mini-Window Content Body --}}
            <div class="flex-1 relative bg-slate-100/80 flex items-stretch justify-center overflow-hidden">
                {{-- Loading Overlay --}}
                <div
                    x-show="frameLoading"
                    x-transition.opacity.duration.150ms
                    class="absolute inset-0 z-10 bg-white/85 backdrop-blur-2xs flex flex-col items-center justify-center gap-2 pointer-events-none"
                >
                    <svg class="w-6 h-6 animate-spin text-brand-blue" viewBox="0 0 24 24" fill="none">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                    </svg>
                    <span class="text-xs font-bold text-slate-600">Memuat {{ $activeMeta['title'] }}...</span>
                </div>

                {{-- Responsive Frame Container --}}
                <div
                    :class="viewport === 'mobile'
                        ? 'w-full max-w-[412px] h-[calc(100%-1.5rem)] my-auto rounded-2xl border-2 border-slate-300 shadow-2xl overflow-hidden bg-white transition-all duration-200'
                        : 'w-full h-full bg-white transition-all duration-200'"
                >
                    <iframe
                        x-ref="roleFrame"
                        wire:key="role-frame-{{ $role }}"
                        src="{{ $iframeUrl }}"
                        title="{{ $activeMeta['title'] }}"
                        @load="frameLoading = false"
                        class="w-full h-full border-0 bg-white block"
                    ></iframe>
                </div>
            </div>
        </div>
    </main>
</div>
