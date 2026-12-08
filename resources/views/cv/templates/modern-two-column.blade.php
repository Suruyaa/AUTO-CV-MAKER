<div class="grid min-h-[1123px] grid-cols-12 bg-white text-[12px] leading-relaxed text-slate-800">
    {{-- Left Accent Sidebar --}}
    <aside class="col-span-4 px-6 py-8 text-white" :style="`background-color: ${cv.design.accent_color}`">
        <template x-if="cv.personal.photo">
            <div class="mb-6 flex justify-center">
                <img :src="cv.personal.photo" alt="Foto Profil" class="h-28 w-28 rounded-full border-4 border-white/25 object-cover shadow-md">
            </div>
        </template>

        {{-- Contact --}}
        <div>
            <h2 class="border-b border-white/25 pb-1.5 text-[10px] font-bold uppercase tracking-[0.16em] text-white/90">
                Kontak
            </h2>
            <div class="mt-3 space-y-2 text-[11px] text-white/90">
                <div x-show="cv.personal.email" class="break-all">
                    <div class="text-[9.5px] uppercase tracking-wider text-white/65">Email</div>
                    <div x-text="cv.personal.email"></div>
                </div>
                <div x-show="cv.personal.phone">
                    <div class="text-[9.5px] uppercase tracking-wider text-white/65">Telepon</div>
                    <div x-text="cv.personal.phone"></div>
                </div>
                <div x-show="cv.personal.location">
                    <div class="text-[9.5px] uppercase tracking-wider text-white/65">Lokasi</div>
                    <div x-text="cv.personal.location"></div>
                </div>
                <div x-show="cv.personal.linkedin" class="break-all">
                    <div class="text-[9.5px] uppercase tracking-wider text-white/65">LinkedIn</div>
                    <div x-text="cv.personal.linkedin"></div>
                </div>
                <div x-show="cv.personal.website" class="break-all">
                    <div class="text-[9.5px] uppercase tracking-wider text-white/65">Portfolio</div>
                    <div x-text="cv.personal.website"></div>
                </div>
            </div>
        </div>

        {{-- Skills --}}
        <div class="mt-6" x-show="hasItems(cv.skills, ['name'])">
            <h2 class="border-b border-white/25 pb-1.5 text-[10px] font-bold uppercase tracking-[0.16em] text-white/90">
                Keahlian
            </h2>
            <ul class="mt-3 space-y-2 text-[11px]">
                <template x-for="(skill, idx) in cv.skills" :key="idx">
                    <li x-show="skill.name" class="flex items-center justify-between gap-2">
                        <span class="font-medium text-white" x-text="skill.name"></span>
                        <span x-show="skill.level" class="rounded bg-white/15 px-1.5 py-0.5 text-[9.5px] text-white/90" x-text="skill.level"></span>
                    </li>
                </template>
            </ul>
        </div>

        {{-- Languages --}}
        <div class="mt-6" x-show="hasItems(cv.languages, ['name'])">
            <h2 class="border-b border-white/25 pb-1.5 text-[10px] font-bold uppercase tracking-[0.16em] text-white/90">
                Bahasa
            </h2>
            <ul class="mt-3 space-y-1.5 text-[11px]">
                <template x-for="(lang, idx) in cv.languages" :key="idx">
                    <li x-show="lang.name">
                        <div class="font-semibold text-white" x-text="lang.name"></div>
                        <div class="text-[10px] text-white/75" x-show="lang.level" x-text="lang.level"></div>
                    </li>
                </template>
            </ul>
        </div>

        {{-- Certifications --}}
        <div class="mt-6" x-show="hasItems(cv.certifications, ['name'])">
            <h2 class="border-b border-white/25 pb-1.5 text-[10px] font-bold uppercase tracking-[0.16em] text-white/90">
                Sertifikasi
            </h2>
            <ul class="mt-3 space-y-2 text-[11px]">
                <template x-for="(cert, idx) in cv.certifications" :key="idx">
                    <li x-show="cert.name">
                        <div class="font-semibold text-white" x-text="cert.name"></div>
                        <div class="text-[10px] text-white/75">
                            <span x-text="cert.issuer"></span>
                            <span x-show="cert.issuer && cert.year"> • </span>
                            <span x-text="cert.year"></span>
                        </div>
                    </li>
                </template>
            </ul>
        </div>
    </aside>

    {{-- Right Main Column --}}
    <div class="col-span-8 px-8 py-8">
        <div class="border-b border-slate-200 pb-4">
            <h1 class="text-[27px] leading-tight font-extrabold tracking-tight text-slate-900" x-text="cv.personal.full_name || 'Nama Lengkap Anda'"></h1>
            <p class="mt-1 text-[13.5px] font-semibold" :style="`color: ${cv.design.accent_color}`" x-show="cv.personal.headline" x-text="cv.personal.headline"></p>
        </div>

        {{-- Summary --}}
        <div class="mt-5" x-show="cv.personal.summary">
            <h2 class="text-[10.5px] font-bold uppercase tracking-[0.15em]" :style="`color: ${cv.design.accent_color}`">
                Tentang Saya
            </h2>
            <p class="mt-1.5 whitespace-pre-line text-justify text-[11.5px] text-slate-600" x-text="cv.personal.summary"></p>
        </div>

        {{-- Experience --}}
        <div class="mt-6" x-show="hasItems(cv.experiences, ['position', 'company', 'description'])">
            <h2 class="text-[10.5px] font-bold uppercase tracking-[0.15em]" :style="`color: ${cv.design.accent_color}`">
                Pengalaman Kerja
            </h2>
            <div class="mt-3 space-y-4">
                <template x-for="(exp, idx) in cv.experiences" :key="idx">
                    <div x-show="exp.position || exp.company || exp.description" class="border-l-2 border-slate-200 pl-3.5">
                        <div class="flex items-baseline justify-between gap-3">
                            <h3 class="text-[13px] font-bold text-slate-900" x-text="exp.position"></h3>
                            <span class="shrink-0 text-[10.5px] font-medium text-slate-500" x-text="exp.period"></span>
                        </div>
                        <div class="text-[11px] font-medium text-slate-500">
                            <span x-text="exp.company"></span>
                            <span x-show="exp.company && exp.location"> • </span>
                            <span x-text="exp.location"></span>
                        </div>
                        <ul class="mt-1.5 list-disc space-y-1 pl-4 text-[11.5px] text-slate-700" x-show="splitBullets(exp.description).length > 0">
                            <template x-for="(line, bIdx) in splitBullets(exp.description)" :key="bIdx">
                                <li x-text="line"></li>
                            </template>
                        </ul>
                    </div>
                </template>
            </div>
        </div>

        {{-- Education --}}
        <div class="mt-6" x-show="hasItems(cv.educations, ['degree', 'institution'])">
            <h2 class="text-[10.5px] font-bold uppercase tracking-[0.15em]" :style="`color: ${cv.design.accent_color}`">
                Pendidikan
            </h2>
            <div class="mt-2.5 space-y-2.5">
                <template x-for="(edu, idx) in cv.educations" :key="idx">
                    <div x-show="edu.degree || edu.institution">
                        <div class="flex items-baseline justify-between gap-3">
                            <h3 class="text-[12.5px] font-bold text-slate-900" x-text="edu.degree"></h3>
                            <span class="shrink-0 text-[10.5px] text-slate-500" x-text="edu.period"></span>
                        </div>
                        <div class="text-[11px] text-slate-600">
                            <span class="font-medium" x-text="edu.institution"></span>
                            <span x-show="edu.gpa"> • <span x-text="edu.gpa"></span></span>
                        </div>
                        <p class="mt-0.5 text-[11px] text-slate-500" x-show="edu.notes" x-text="edu.notes"></p>
                    </div>
                </template>
            </div>
        </div>

        {{-- Projects --}}
        <div class="mt-6" x-show="hasItems(cv.projects, ['name', 'description'])">
            <h2 class="text-[10.5px] font-bold uppercase tracking-[0.15em]" :style="`color: ${cv.design.accent_color}`">
                Proyek Pilihan
            </h2>
            <div class="mt-2.5 space-y-2.5">
                <template x-for="(proj, idx) in cv.projects" :key="idx">
                    <div x-show="proj.name || proj.description">
                        <div class="flex items-baseline justify-between gap-3">
                            <div class="text-[12.5px] font-bold text-slate-900">
                                <span x-text="proj.name"></span>
                                <span x-show="proj.role" class="font-normal text-slate-500" x-text="` (${proj.role})`"></span>
                            </div>
                            <span class="shrink-0 text-[10.5px] text-slate-500" x-text="proj.period"></span>
                        </div>
                        <p class="text-[10.5px] font-medium" :style="`color: ${cv.design.accent_color}`" x-show="proj.link" x-text="proj.link"></p>
                        <p class="mt-0.5 text-[11.5px] text-slate-600" x-show="proj.description" x-text="proj.description"></p>
                    </div>
                </template>
            </div>
        </div>
    </div>
</div>
