<div class="space-y-4">
    <div class="flex items-center justify-between gap-2">
        <div>
            <h2 class="text-sm font-bold text-slate-900">Riwayat Pendidikan</h2>
            <p class="text-xs text-slate-500">Cantumkan pendidikan terakhir atau yang paling relevan.</p>
        </div>
        <button
            type="button"
            @click="addEducation()"
            class="inline-flex shrink-0 items-center gap-1 rounded-lg bg-slate-900 px-3 py-1.5 text-xs font-semibold text-white transition hover:bg-slate-800"
        >
            + Tambah
        </button>
    </div>

    <template x-if="cv.educations.length === 0">
        <div class="cv-card text-center text-xs text-slate-500">
            Belum ada riwayat pendidikan. Klik <strong>+ Tambah</strong> untuk menambahkan.
        </div>
    </template>

    <div class="space-y-3">
        <template x-for="(edu, idx) in cv.educations" :key="idx">
            <div class="cv-card space-y-3">
                <div class="flex items-center justify-between border-b border-slate-100 pb-2">
                    <span class="text-xs font-bold text-slate-700" x-text="edu.degree || `Pendidikan #${idx + 1}`"></span>
                    <div class="flex items-center gap-1">
                        <button type="button" @click="moveItem('educations', idx, -1)" :disabled="idx === 0" class="rounded p-1 text-slate-400 hover:bg-slate-100 hover:text-slate-700 disabled:opacity-30">↑</button>
                        <button type="button" @click="moveItem('educations', idx, 1)" :disabled="idx === cv.educations.length - 1" class="rounded p-1 text-slate-400 hover:bg-slate-100 hover:text-slate-700 disabled:opacity-30">↓</button>
                        <button type="button" @click="removeEducation(idx)" class="rounded px-2 py-0.5 text-xs font-medium text-rose-600 hover:bg-rose-50">Hapus</button>
                    </div>
                </div>

                <div>
                    <label class="cv-label">Gelar & Jurusan</label>
                    <input type="text" x-model="edu.degree" placeholder="S1 Teknik Informatika" class="cv-input">
                </div>

                <div>
                    <label class="cv-label">Institusi / Universitas</label>
                    <input type="text" x-model="edu.institution" placeholder="Universitas Yogyakarta Merdeka" class="cv-input">
                </div>

                <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">
                    <div>
                        <label class="cv-label">Periode</label>
                        <input type="text" x-model="edu.period" placeholder="2019 – 2023" class="cv-input">
                    </div>
                    <div>
                        <label class="cv-label">IPK / Nilai (Opsional)</label>
                        <input type="text" x-model="edu.gpa" placeholder="IPK 3.85 / 4.00" class="cv-input">
                    </div>
                </div>

                <div>
                    <label class="cv-label">Catatan / Organisasi (Opsional)</label>
                    <input type="text" x-model="edu.notes" placeholder="Asisten Praktikum, Ketua Himpunan, dll." class="cv-input">
                </div>
            </div>
        </template>
    </div>
</div>
