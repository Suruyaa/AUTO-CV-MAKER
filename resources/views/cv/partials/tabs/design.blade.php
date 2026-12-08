<div class="space-y-5">
    <div>
        <h2 class="text-sm font-bold text-slate-900">Tampilan & Template CV</h2>
        <p class="text-xs text-slate-500">Ganti layout, warna aksen, dan tipografi secara instan.</p>
    </div>

    {{-- Templates --}}
    <div class="space-y-2.5">
        <label class="cv-label">Pilih Template</label>
        <div class="grid grid-cols-1 gap-2.5">
            <template x-for="tpl in meta.templates" :key="tpl.id">
                <button
                    type="button"
                    @click="cv.design.template = tpl.id"
                    :class="cv.design.template === tpl.id
                        ? 'border-slate-900 bg-slate-900/[0.03] ring-2 ring-slate-900/15'
                        : 'border-slate-200 bg-white hover:border-slate-300'"
                    class="flex flex-col rounded-xl border p-3.5 text-left transition"
                >
                    <div class="flex items-center justify-between gap-2">
                        <span class="text-sm font-bold text-slate-900" x-text="tpl.name"></span>
                        <span class="rounded-full bg-slate-100 px-2 py-0.5 text-[10px] font-semibold uppercase tracking-wide text-slate-600" x-text="tpl.tag"></span>
                    </div>
                    <p class="mt-1 text-xs text-slate-500" x-text="tpl.description"></p>
                </button>
            </template>
        </div>
    </div>

    {{-- Accent Color --}}
    <div class="cv-card space-y-3">
        <label class="cv-label">Warna Aksen</label>
        <div class="flex flex-wrap items-center gap-2.5">
            <template x-for="color in meta.colors" :key="color.hex">
                <button
                    type="button"
                    @click="cv.design.accent_color = color.hex"
                    :style="`background-color: ${color.hex}`"
                    :title="color.name"
                    :class="cv.design.accent_color.toLowerCase() === color.hex.toLowerCase() ? 'ring-2 ring-offset-2 ring-slate-900 scale-110' : 'hover:scale-105'"
                    class="h-8 w-8 rounded-full border border-black/10 transition"
                ></button>
            </template>

            <label class="ml-1 flex cursor-pointer items-center gap-2 rounded-lg border border-slate-200 bg-slate-50 px-2.5 py-1.5 text-xs font-medium text-slate-700">
                <input type="color" x-model="cv.design.accent_color" class="h-5 w-5 cursor-pointer border-0 bg-transparent p-0">
                <span x-text="cv.design.accent_color" class="font-mono text-[11px] uppercase"></span>
            </label>
        </div>
    </div>

    {{-- Font Family --}}
    <div class="cv-card space-y-2.5">
        <label class="cv-label">Gaya Huruf (Font)</label>
        <div class="grid grid-cols-1 gap-2 sm:grid-cols-3">
            <template x-for="font in meta.fonts" :key="font.id">
                <button
                    type="button"
                    @click="cv.design.font = font.id"
                    :class="cv.design.font === font.id
                        ? 'border-slate-900 bg-slate-900 text-white'
                        : 'border-slate-200 bg-white text-slate-700 hover:bg-slate-50'"
                    class="rounded-lg border px-3 py-2.5 text-left transition"
                >
                    <div class="text-xs font-bold" x-text="font.name"></div>
                    <div class="mt-0.5 text-[10px] opacity-75" x-text="font.preview"></div>
                </button>
            </template>
        </div>
    </div>
</div>
