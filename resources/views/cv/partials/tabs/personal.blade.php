<div class="space-y-4">
    <div>
        <h2 class="text-sm font-bold text-slate-900">Data Pribadi & Ringkasan</h2>
        <p class="text-xs text-slate-500">Informasi utama yang tampil di bagian atas CV Anda.</p>
    </div>

    {{-- Photo Upload --}}
    <div class="cv-card flex items-center gap-4">
        <div class="relative h-16 w-16 shrink-0 overflow-hidden rounded-full border border-slate-200 bg-slate-100">
            <template x-if="cv.personal.photo">
                <img :src="cv.personal.photo" alt="Foto Profil" class="h-full w-full object-cover">
            </template>
            <template x-if="!cv.personal.photo">
                <div class="flex h-full w-full items-center justify-center text-slate-400">
                    <svg class="h-7 w-7" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.6">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                    </svg>
                </div>
            </template>
        </div>
        <div class="min-w-0 flex-1">
            <p class="text-xs font-semibold text-slate-800">Foto Profil (Opsional)</p>
            <p class="mb-2 text-[11px] text-slate-500">PNG/JPG, otomatis di-crop persegi agar rapi di PDF.</p>
            <div class="flex flex-wrap items-center gap-2">
                <label class="inline-flex cursor-pointer items-center rounded-lg border border-slate-300 bg-white px-2.5 py-1 text-xs font-semibold text-slate-700 transition hover:bg-slate-50">
                    <span>Unggah Foto</span>
                    <input type="file" accept="image/png,image/jpeg,image/webp" @change="handlePhotoUpload($event)" class="hidden">
                </label>
                <button
                    type="button"
                    x-show="cv.personal.photo"
                    @click="removePhoto()"
                    class="rounded-lg px-2 py-1 text-xs font-medium text-rose-600 transition hover:bg-rose-50"
                >
                    Hapus
                </button>
            </div>
        </div>
    </div>

    {{-- Basic Info --}}
    <div class="cv-card space-y-3">
        <div>
            <label class="cv-label">Nama Lengkap *</label>
            <input type="text" x-model="cv.personal.full_name" placeholder="Contoh: Nadia Pratama Putra" class="cv-input">
        </div>

        <div>
            <label class="cv-label">Jabatan / Headline</label>
            <input type="text" x-model="cv.personal.headline" placeholder="Contoh: Full-Stack Web Developer" class="cv-input">
        </div>

        <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">
            <div>
                <label class="cv-label">Email</label>
                <input type="email" x-model="cv.personal.email" placeholder="nama@email.com" class="cv-input">
            </div>
            <div>
                <label class="cv-label">No. Telepon / WA</label>
                <input type="text" x-model="cv.personal.phone" placeholder="+62 812-xxxx-xxxx" class="cv-input">
            </div>
        </div>

        <div>
            <label class="cv-label">Domisili / Lokasi</label>
            <input type="text" x-model="cv.personal.location" placeholder="Yogyakarta, Indonesia" class="cv-input">
        </div>

        <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">
            <div>
                <label class="cv-label">LinkedIn</label>
                <input type="text" x-model="cv.personal.linkedin" placeholder="linkedin.com/in/username" class="cv-input">
            </div>
            <div>
                <label class="cv-label">Website / Portfolio</label>
                <input type="text" x-model="cv.personal.website" placeholder="portfolio.dev" class="cv-input">
            </div>
        </div>

        <div>
            <label class="cv-label">Ringkasan Profil</label>
            <textarea
                rows="4"
                x-model="cv.personal.summary"
                placeholder="Ceritakan secara singkat pengalaman, keahlian utama, dan pencapaian terbaik Anda..."
                class="cv-input resize-y"
            ></textarea>
        </div>
    </div>
</div>
