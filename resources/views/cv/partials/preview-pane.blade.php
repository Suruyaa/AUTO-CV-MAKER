{{-- Preview Top Toolbar --}}
<div class="flex shrink-0 flex-wrap items-center justify-between gap-2 border-b border-slate-300/70 bg-slate-100/90 px-4 py-2.5 backdrop-blur-xs">
    <div class="flex items-center gap-1.5">
        <span class="mr-1 text-[11px] font-semibold uppercase tracking-wider text-slate-500">Template:</span>
        <template x-for="tpl in meta.templates" :key="tpl.id">
            <button
                type="button"
                @click="cv.design.template = tpl.id"
                :class="cv.design.template === tpl.id
                    ? 'bg-slate-900 text-white'
                    : 'bg-white text-slate-700 hover:bg-slate-50 border border-slate-200'"
                class="rounded-md px-2.5 py-1 text-xs font-medium transition"
                x-text="tpl.name"
            ></button>
        </template>
    </div>

    <div class="flex items-center gap-1 rounded-lg border border-slate-200 bg-white p-0.5 text-[11px] font-semibold">
        <button
            type="button"
            @click="setZoom('auto')"
            :class="zoomMode === 'auto' ? 'bg-slate-900 text-white' : 'text-slate-600 hover:text-slate-900'"
            class="rounded-md px-2 py-1 transition"
        >
            Auto Fit
        </button>
        <button
            type="button"
            @click="setZoom('75')"
            :class="zoomMode === '75' ? 'bg-slate-900 text-white' : 'text-slate-600 hover:text-slate-900'"
            class="rounded-md px-2 py-1 transition"
        >
            75%
        </button>
        <button
            type="button"
            @click="setZoom('100')"
            :class="zoomMode === '100' ? 'bg-slate-900 text-white' : 'text-slate-600 hover:text-slate-900'"
            class="rounded-md px-2 py-1 transition"
        >
            100%
        </button>
    </div>
</div>

{{-- Scrollable A4 Canvas Area --}}
<div x-ref="previewWrapper" class="cv-scroll min-h-0 flex-1 overflow-auto p-6">
    <div class="flex justify-center">
        <div
            :style="`width: ${Math.round(794 * previewScale)}px; min-height: ${Math.round(1123 * previewScale)}px;`"
            class="relative shrink-0"
        >
            <div
                class="a4-sheet absolute top-0 left-1/2 overflow-hidden"
                :class="fontClass"
                :style="`transform: translateX(-50%) scale(${previewScale});`"
            >
                <div x-show="cv.design.template === 'ats-classic'" x-cloak>
                    @include('cv.templates.ats-classic')
                </div>
                <div x-show="cv.design.template === 'modern-two-column'" x-cloak>
                    @include('cv.templates.modern-two-column')
                </div>
                <div x-show="cv.design.template === 'minimalist-executive'" x-cloak>
                    @include('cv.templates.minimalist-executive')
                </div>
            </div>
        </div>
    </div>
</div>
