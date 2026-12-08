<div class="min-h-[1123px] bg-white text-[12px] leading-relaxed text-slate-800">
    {{-- Subtle Top Accent Bar --}}
    <div class="h-2 w-full" :style="`background-color: ${cv.design.accent_color}`"></div>

    <div class="px-11 py-9">
        {{-- Executive Header --}}
        <div class="flex items-center justify-between gap-6 border-b border-slate-200 pb-5">
            <div class="flex items-center gap-4">
                <template x-if="cv.personal.photo">
                    <img :src="cv.personal.photo" alt="Foto Profil" class="h-16 w-16 shrink-0 rounded-full border border-slate-200 object-cover">
                </template>
                <div>
                    <h1 class="text-[24px] font-bold tracking-tight text-slate-900" x-text="cv.personal.full_name || 'Nama Lengkap Anda'"></h1>
                    <p class="mt-0.5 text-[13px] font-medium" :style="`color: ${cv.design.accent_color}`" x-show="cv.personal.headline" x-text="cv.personal.headline"></p>
                </div>
            </div>

            <div class="space-y-0.5 text-right text-[10.5px] text-slate-500">
                <div x-show="cv.personal.email" x-text="cv.personal.email"></div>
                <div x-show="cv.personal.phone" x-text="cv.personal.phone"></div>
                <div x-show="cv.personal.location" x-text="cv.personal.location"></div>
                <div x-show="cv.personal.linkedin || cv.personal.website">
                    <span x-text="cv.personal.linkedin"></span>
                    <span x-show="cv.personal.linkedin && cv.personal.website"> | </span>
                    <span x-text="cv.personal.website"></span>
                </div>
            </div>
        </div>

        {{-- Summary --}}
        <div class="mt-5" x-show="cv.personal.summary">
            <p class="border-l-3 pl-3.5 whitespace-pre-line text-[12px] text-slate-700" :style="`border-color: ${cv.design.accent_color}`" x-text="cv.personal.summary"></p>
        </div>

        {{-- Experience --}}
        <div class="mt-6" x-show="hasItems(cv.experiences, ['position', 'company', 'description'])">
            <div class="mb-3 flex items-center gap-3">
                <h2 class="text-[10.5px] font-bold uppercase tracking-[0.18em]" :style="`color: ${cv.design.accent_color}`">Pengalaman</h2>
                <div class="h-px flex-1 bg-slate-200"></div>
            </div>
            <div class="space-y-4">
                <template x-for="(exp, idx) in cv.experiences" :key="idx">
                    <div x-show="exp.position || exp.company || exp.description" class="grid grid-cols-12 gap-4">
                        <div class="col-span-3 pt-0.5 text-[10.5px] font-medium text-slate-500">
                            <div x-text="exp.period"></div>
                            <div class="mt-0.5 text-[10px] text-slate-400" x-text="exp.location"></div>
                        </div>
                        <div class="col-span-9">
                            <h3 class="text-[12.5px] font-bold text-slate-900" x-text="exp.position"></h3>
                            <div class="text-[11px] font-medium text-slate-600" x-text="exp.company"></div>
                            <ul class="mt-1.5 list-disc space-y-1 pl-4 text-[11px] text-slate-700" x-show="splitBullets(exp.description).length > 0">
                                <template x-for="(line, bIdx) in splitBullets(exp.description)" :key="bIdx">
                                    <li x-text="line"></li>
                                </template>
                            </ul>
                        </div>
                    </div>
                </template>
            </div>
        </div>

        {{-- Education --}}
        <div class="mt-6" x-show="hasItems(cv.educations, ['degree', 'institution'])">
            <div class="mb-3 flex items-center gap-3">
                <h2 class="text-[10.5px] font-bold uppercase tracking-[0.18em]" :style="`color: ${cv.design.accent_color}`">Pendidikan</h2>
                <div class="h-px flex-1 bg-slate-200"></div>
            </div>
            <div class="space-y-3">
                <template x-for="(edu, idx) in cv.educations" :key="idx">
                    <div x-show="edu.degree || edu.institution" class="grid grid-cols-12 gap-4">
                        <div class="col-span-3 pt-0.5 text-[10.5px] font-medium text-slate-500" x-text="edu.period"></div>
                        <div class="col-span-9">
                            <h3 class="text-[12px] font-bold text-slate-900" x-text="edu.degree"></h3>
                            <div class="text-[11px] text-slate-600">
                                <span x-text="edu.institution"></span>
                                <span x-show="edu.gpa"> • <span x-text="edu.gpa"></span></span>
                            </div>
                            <p class="mt-0.5 text-[10.5px] text-slate-500" x-show="edu.notes" x-text="edu.notes"></p>
                        </div>
                    </div>
                </template>
            </div>
        </div>

        {{-- Projects --}}
        <div class="mt-6" x-show="hasItems(cv.projects, ['name', 'description'])">
            <div class="mb-3 flex items-center gap-3">
                <h2 class="text-[10.5px] font-bold uppercase tracking-[0.18em]" :style="`color: ${cv.design.accent_color}`">Proyek</h2>
                <div class="h-px flex-1 bg-slate-200"></div>
            </div>
            <div class="space-y-3">
                <template x-for="(proj, idx) in cv.projects" :key="idx">
                    <div x-show="proj.name || proj.description" class="grid grid-cols-12 gap-4">
                        <div class="col-span-3 pt-0.5 text-[10.5px] font-medium text-slate-500" x-text="proj.period"></div>
                        <div class="col-span-9">
                            <div class="text-[12px] font-bold text-slate-900">
                                <span x-text="proj.name"></span>
                                <span x-show="proj.role" class="font-normal text-slate-500" x-text="` — ${proj.role}`"></span>
                            </div>
                            <p class="text-[10.5px]" :style="`color: ${cv.design.accent_color}`" x-show="proj.link" x-text="proj.link"></p>
                            <p class="mt-0.5 text-[11px] text-slate-700" x-show="proj.description" x-text="proj.description"></p>
                        </div>
                    </div>
                </template>
            </div>
        </div>

        {{-- Bottom Grid: Skills + Certifications & Languages --}}
        <div class="mt-6 grid grid-cols-12 gap-6 border-t border-slate-200 pt-5" x-show="hasItems(cv.skills, ['name']) || hasItems(cv.certifications, ['name']) || hasItems(cv.languages, ['name'])">
            <div class="col-span-7" x-show="hasItems(cv.skills, ['name'])">
                <h2 class="mb-2 text-[10.5px] font-bold uppercase tracking-[0.18em]" :style="`color: ${cv.design.accent_color}`">Keahlian</h2>
                <div class="flex flex-wrap gap-1.5">
                    <template x-for="(skill, idx) in cv.skills" :key="idx">
                        <span x-show="skill.name" class="rounded border border-slate-200 px-2.5 py-0.5 text-[10.5px] font-medium text-slate-700" x-text="skill.name"></span>
                    </template>
                </div>
            </div>

            <div class="col-span-5 space-y-4">
                <div x-show="hasItems(cv.certifications, ['name'])">
                    <h2 class="mb-1.5 text-[10.5px] font-bold uppercase tracking-[0.18em]" :style="`color: ${cv.design.accent_color}`">Sertifikasi</h2>
                    <ul class="space-y-1 text-[10.5px]">
                        <template x-for="(cert, idx) in cv.certifications" :key="idx">
                            <li x-show="cert.name">
                                <span class="font-semibold text-slate-800" x-text="cert.name"></span>
                                <span class="text-slate-500" x-show="cert.year" x-text="` (${cert.year})`"></span>
                            </li>
                        </template>
                    </ul>
                </div>

                <div x-show="hasItems(cv.languages, ['name'])">
                    <h2 class="mb-1.5 text-[10.5px] font-bold uppercase tracking-[0.18em]" :style="`color: ${cv.design.accent_color}`">Bahasa</h2>
                    <ul class="space-y-0.5 text-[10.5px]">
                        <template x-for="(lang, idx) in cv.languages" :key="idx">
                            <li x-show="lang.name" class="flex justify-between gap-2">
                                <span class="font-medium text-slate-800" x-text="lang.name"></span>
                                <span class="text-slate-500" x-text="lang.level"></span>
                            </li>
                        </template>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>
