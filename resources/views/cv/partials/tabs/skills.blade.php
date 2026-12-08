<div class="space-y-4">
    <div>
        <h2 class="text-sm font-bold text-slate-900">Keahlian (Skills)</h2>
        <p class="text-xs text-slate-500">Tambahkan hard skill maupun soft skill utama Anda.</p>
    </div>

    <div class="cv-card space-y-3">
        <div class="grid grid-cols-1 gap-2 sm:grid-cols-12">
            <div class="sm:col-span-6">
                <input
                    type="text"
                    x-model="newSkillName"
                    @keydown.enter.prevent="addSkill()"
                    placeholder="Contoh: Laravel, Figma, SQL..."
                    class="cv-input"
                >
            </div>
            <div class="sm:col-span-4">
                <select x-model="newSkillLevel" class="cv-input">
                    <option value="Mahir">Mahir</option>
                    <option value="Menengah">Menengah</option>
                    <option value="Dasar">Dasar</option>
                    <option value="">Tanpa Level</option>
                </select>
            </div>
            <div class="sm:col-span-2">
                <button
                    type="button"
                    @click="addSkill()"
                    class="w-full rounded-lg bg-slate-900 px-3 py-2 text-xs font-semibold text-white transition hover:bg-slate-800"
                >
                    Tambah
                </button>
            </div>
        </div>

        <div class="space-y-2 pt-1">
            <template x-for="(skill, idx) in cv.skills" :key="idx">
                <div class="flex items-center gap-2 rounded-lg border border-slate-200/80 bg-slate-50/70 px-2.5 py-1.5">
                    <input type="text" x-model="skill.name" placeholder="Nama keahlian" class="min-w-0 flex-1 bg-transparent text-xs font-medium text-slate-800 focus:outline-none">
                    <select x-model="skill.level" class="rounded border border-slate-200 bg-white px-2 py-1 text-[11px] text-slate-600 focus:outline-none">
                        <option value="Mahir">Mahir</option>
                        <option value="Menengah">Menengah</option>
                        <option value="Dasar">Dasar</option>
                        <option value="">Tanpa Level</option>
                    </select>
                    <button type="button" @click="removeSkill(idx)" class="rounded px-1.5 py-0.5 text-xs text-rose-600 hover:bg-rose-50" title="Hapus">✕</button>
                </div>
            </template>
        </div>
    </div>
</div>
