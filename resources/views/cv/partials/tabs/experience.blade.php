<div class="space-y-4">
    <div class="flex items-center justify-between gap-2">
        <div>
            <h2 class="text-sm font-bold text-slate-900">Pengalaman Kerja</h2>
            <p class="text-xs text-slate-500">Tulis 1 pencapaian per baris agar otomatis jadi poin bullet.</p>
        </div>
        <button
            type="button"
            @click="addExperience()"
            class="inline-flex shrink-0 items-center gap-1 rounded-lg bg-slate-900 px-3 py-1.5 text-xs font-semibold text-white transition hover:bg-slate-800"
        >
            + Tambah
        </button>
    </div>

    <template x-if="cv.experiences.length === 0">
        <div class="cv-card text-center text-xs text-slate-500">
            Belum ada pengalaman kerja. Klik <strong>+ Tambah</strong> untuk menambahkan.
        </div>
    </template>

    <div class="space-y-3">
        <template x-for="(exp, idx) in cv.experiences" :key="idx">
            <div class="cv-card space-y-3">
                <div class="flex items-center justify-between border-b border-slate-100 pb-2">
                    <span class="text-xs font-bold text-slate-700" x-text="exp.position || `Pengalaman #${idx + 1}`"></span>
                    <div class="flex items-center gap-1">
                        <button type="button" @click="moveItem('experiences', idx, -1)" :disabled="idx === 0" class="rounded p-1 text-slate-400 hover:bg-slate-100 hover:text-slate-700 disabled:opacity-30" title="Geser ke atas">↑</button>
                        <button type="button" @click="moveItem('experiences', idx, 1)" :disabled="idx === cv.experiences.length - 1" class="rounded p-1 text-slate-400 hover:bg-slate-100 hover:text-slate-700 disabled:opacity-30" title="Geser ke bawah">↓</button>
                        <button type="button" @click="removeExperience(idx)" class="rounded px-2 py-0.5 text-xs font-medium text-rose-600 hover:bg-rose-50">Hapus</button>
                    </div>
                </div>

                <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">
                    <div>
                        <label class="cv-label">Posisi / Jabatan</label>
                        <input type="text" x-model="exp.position" placeholder="Senior Laravel Developer" class="cv-input">
                    </div>
                    <div>
                        <label class="cv-label">Perusahaan</label>
                        <input type="text" x-model="exp.company" placeholder="PT Teknologi Nusantara" class="cv-input">
                    </div>
                </div>

                <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">
                    <div>
                        <label class="cv-label">Periode</label>
                        <input type="text" x-model="exp.period" placeholder="Jan 2023 – Sekarang" class="cv-input">
                    </div>
                    <div>
                        <label class="cv-label">Lokasi</label>
                        <input type="text" x-model="exp.location" placeholder="Jakarta / Remote" class="cv-input">
                    </div>
                </div>

                <div>
                    <label class="cv-label">Deskripsi & Pencapaian (1 baris = 1 bullet)</label>
                    <textarea
                        rows="4"
                        x-model="exp.description"
                        placeholder="Mengembangkan fitur X yang meningkatkan konversi 30%&#10;Mengoptimalkan query database sehingga waktu respon turun 40%"
                        class="cv-input resize-y"
                    ></textarea>
                </div>
            </div>
        </template>
    </div>
</div>
