<div class="space-y-5">
    {{-- Projects --}}
    <div class="space-y-3">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="text-sm font-bold text-slate-900">Proyek Pilihan</h2>
                <p class="text-xs text-slate-500">Opsional — otomatis tersembunyi jika kosong.</p>
            </div>
            <button type="button" @click="addProject()" class="rounded-lg bg-slate-900 px-3 py-1.5 text-xs font-semibold text-white hover:bg-slate-800">
                + Proyek
            </button>
        </div>

        <template x-for="(proj, idx) in cv.projects" :key="idx">
            <div class="cv-card space-y-2.5">
                <div class="flex items-center justify-between border-b border-slate-100 pb-1.5">
                    <span class="text-xs font-bold text-slate-700" x-text="proj.name || `Proyek #${idx + 1}`"></span>
                    <button type="button" @click="removeProject(idx)" class="text-xs font-medium text-rose-600 hover:underline">Hapus</button>
                </div>
                <div class="grid grid-cols-1 gap-2.5 sm:grid-cols-2">
                    <input type="text" x-model="proj.name" placeholder="Nama Proyek" class="cv-input">
                    <input type="text" x-model="proj.role" placeholder="Peran (mis. Lead Dev)" class="cv-input">
                </div>
                <div class="grid grid-cols-1 gap-2.5 sm:grid-cols-2">
                    <input type="text" x-model="proj.period" placeholder="Tahun / Periode" class="cv-input">
                    <input type="text" x-model="proj.link" placeholder="github.com/..." class="cv-input">
                </div>
                <textarea rows="2" x-model="proj.description" placeholder="Ringkasan singkat proyek dan dampaknya..." class="cv-input resize-y"></textarea>
            </div>
        </template>
    </div>

    {{-- Certifications --}}
    <div class="space-y-3">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="text-sm font-bold text-slate-900">Sertifikasi</h2>
                <p class="text-xs text-slate-500">Lisensi, sertifikasi profesi, atau pelatihan.</p>
            </div>
            <button type="button" @click="addCertification()" class="rounded-lg bg-slate-900 px-3 py-1.5 text-xs font-semibold text-white hover:bg-slate-800">
                + Sertifikasi
            </button>
        </div>

        <template x-for="(cert, idx) in cv.certifications" :key="idx">
            <div class="cv-card space-y-2.5">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-bold text-slate-700" x-text="cert.name || `Sertifikasi #${idx + 1}`"></span>
                    <button type="button" @click="removeCertification(idx)" class="text-xs font-medium text-rose-600 hover:underline">Hapus</button>
                </div>
                <input type="text" x-model="cert.name" placeholder="Nama Sertifikasi" class="cv-input">
                <div class="grid grid-cols-1 gap-2.5 sm:grid-cols-3">
                    <input type="text" x-model="cert.issuer" placeholder="Penerbit" class="cv-input sm:col-span-2">
                    <input type="text" x-model="cert.year" placeholder="Tahun" class="cv-input">
                </div>
            </div>
        </template>
    </div>

    {{-- Languages --}}
    <div class="space-y-3">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="text-sm font-bold text-slate-900">Bahasa</h2>
                <p class="text-xs text-slate-500">Kemampuan bahasa yang dikuasai.</p>
            </div>
            <button type="button" @click="addLanguage()" class="rounded-lg bg-slate-900 px-3 py-1.5 text-xs font-semibold text-white hover:bg-slate-800">
                + Bahasa
            </button>
        </div>

        <div class="space-y-2">
            <template x-for="(lang, idx) in cv.languages" :key="idx">
                <div class="cv-card flex items-center gap-2 !p-2.5">
                    <input type="text" x-model="lang.name" placeholder="Bahasa Inggris" class="cv-input !py-1.5">
                    <input type="text" x-model="lang.level" placeholder="Profesional / Aktif" class="cv-input !py-1.5">
                    <button type="button" @click="removeLanguage(idx)" class="rounded px-2 py-1 text-xs text-rose-600 hover:bg-rose-50">✕</button>
                </div>
            </template>
        </div>
    </div>
</div>
