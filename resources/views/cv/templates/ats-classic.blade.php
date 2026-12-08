<div class="min-h-[1123px] bg-white px-11 py-10 text-[12.5px] leading-relaxed text-slate-800">
    {{-- Header --}}
    <div class="flex items-start justify-between gap-6 border-b-2 pb-4" :style="`border-color: ${cv.design.accent_color}`">
        <div class="min-w-0 flex-1">
            <h1 class="text-[26px] font-extrabold tracking-tight text-slate-900" x-text="cv.personal.full_name || 'Nama Lengkap Anda'"></h1>
            <p class="mt-0.5 text-[14px] font-semibold" :style="`color: ${cv.design.accent_color}`" x-show="cv.personal.headline" x-text="cv.personal.headline"></p>

            <div class="mt-2.5 flex flex-wrap items-center gap-x-3 gap-y-1 text-[11px] text-slate-600">
                <span x-show="cv.personal.email" x-text="cv.personal.email"></span>
                <span x-show="cv.personal.phone">• <span x-text="cv.personal.phone"></span></span>
                <span x-show="cv.personal.location">• <span x-text="cv.personal.location"></span></span>
                <span x-show="cv.personal.linkedin">• <span x-text="cv.personal.linkedin"></span></span>
                <span x-show="cv.personal.website">• <span x-text="cv.personal.website"></span></span>
            </div>
        </div>

        <template x-if="cv.personal.photo">
            <img :src="cv.personal.photo" alt="Foto Profil" class="h-20 w-20 shrink-0 rounded-lg border border-slate-200 object-cover">
        </template>
    </div>

    {{-- Summary --}}
    <div class="mt-5" x-show="cv.personal.summary">
        <h2 class="border-b border-slate-200 pb-1 text-[11px] font-bold uppercase tracking-[0.14em]" :style="`color: ${cv.design.accent_color}`">
            Ringkasan Profil
        </h2>
        <p class="mt-2 whitespace-pre-line text-justify text-[12px] text-slate-700" x-text="cv.personal.summary"></p>
    </div>

    {{-- Experience --}}
    <div class="mt-5" x-show="hasItems(cv.experiences, ['position', 'company', 'description'])">
        <h2 class="border-b border-slate-200 pb-1 text-[11px] font-bold uppercase tracking-[0.14em]" :style="`color: ${cv.design.accent_color}`">
            Pengalaman Kerja
        </h2>
        <div class="mt-2.5 space-y-3.5">
            <template x-for="(exp, idx) in cv.experiences" :key="idx">
                <div x-show="exp.position || exp.company || exp.description">
                    <div class="flex items-baseline justify-between gap-4">
                        <h3 class="text-[13px] font-bold text-slate-900" x-text="exp.position"></h3>
                        <span class="shrink-0 text-[11px] font-medium text-slate-500" x-text="exp.period"></span>
                    </div>
                    <div class="text-[11.5px] font-semibold text-slate-600">
                        <span x-text="exp.company"></span>
                        <span x-show="exp.company && exp.location"> — </span>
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
    <div class="mt-5" x-show="hasItems(cv.educations, ['degree', 'institution'])">
        <h2 class="border-b border-slate-200 pb-1 text-[11px] font-bold uppercase tracking-[0.14em]" :style="`color: ${cv.design.accent_color}`">
            Pendidikan
        </h2>
        <div class="mt-2.5 space-y-2.5">
            <template x-for="(edu, idx) in cv.educations" :key="idx">
                <div x-show="edu.degree || edu.institution">
                    <div class="flex items-baseline justify-between gap-4">
                        <h3 class="text-[12.5px] font-bold text-slate-900" x-text="edu.degree"></h3>
                        <span class="shrink-0 text-[11px] font-medium text-slate-500" x-text="edu.period"></span>
                    </div>
                    <div class="text-[11.5px] text-slate-600">
                        <span class="font-medium" x-text="edu.institution"></span>
                        <span x-show="edu.gpa"> • <span x-text="edu.gpa"></span></span>
                    </div>
                    <p class="mt-0.5 text-[11px] text-slate-600" x-show="edu.notes" x-text="edu.notes"></p>
                </div>
            </template>
        </div>
    </div>

    {{-- Skills --}}
    <div class="mt-5" x-show="hasItems(cv.skills, ['name'])">
        <h2 class="border-b border-slate-200 pb-1 text-[11px] font-bold uppercase tracking-[0.14em]" :style="`color: ${cv.design.accent_color}`">
            Keahlian
        </h2>
        <div class="mt-2 flex flex-wrap gap-1.5">
            <template x-for="(skill, idx) in cv.skills" :key="idx">
                <span x-show="skill.name" class="rounded bg-slate-100 px-2.5 py-1 text-[11px] font-medium text-slate-800">
                    <span x-text="skill.name"></span>
                    <span x-show="skill.level" class="text-slate-500" x-text="` (${skill.level})`"></span>
                </span>
            </template>
        </div>
    </div>

    {{-- Projects --}}
    <div class="mt-5" x-show="hasItems(cv.projects, ['name', 'description'])">
        <h2 class="border-b border-slate-200 pb-1 text-[11px] font-bold uppercase tracking-[0.14em]" :style="`color: ${cv.design.accent_color}`">
            Proyek Pilihan
        </h2>
        <div class="mt-2.5 space-y-2.5">
            <template x-for="(proj, idx) in cv.projects" :key="idx">
                <div x-show="proj.name || proj.description">
                    <div class="flex items-baseline justify-between gap-4">
                        <div class="text-[12.5px] font-bold text-slate-900">
                            <span x-text="proj.name"></span>
                            <span x-show="proj.role" class="font-normal text-slate-600" x-text="` — ${proj.role}`"></span>
                        </div>
                        <span class="shrink-0 text-[11px] text-slate-500" x-text="proj.period"></span>
                    </div>
                    <p class="text-[11px] font-medium" :style="`color: ${cv.design.accent_color}`" x-show="proj.link" x-text="proj.link"></p>
                    <p class="mt-0.5 text-[11.5px] text-slate-700" x-show="proj.description" x-text="proj.description"></p>
                </div>
            </template>
        </div>
    </div>

    {{-- Certifications & Languages --}}
    <div class="mt-5 grid grid-cols-2 gap-6" x-show="hasItems(cv.certifications, ['name']) || hasItems(cv.languages, ['name'])">
        <div x-show="hasItems(cv.certifications, ['name'])">
            <h2 class="border-b border-slate-200 pb-1 text-[11px] font-bold uppercase tracking-[0.14em]" :style="`color: ${cv.design.accent_color}`">
                Sertifikasi
            </h2>
            <ul class="mt-2 space-y-1.5 text-[11.5px]">
                <template x-for="(cert, idx) in cv.certifications" :key="idx">
                    <li x-show="cert.name">
                        <span class="font-semibold text-slate-900" x-text="cert.name"></span>
                        <div class="text-[11px] text-slate-500">
                            <span x-text="cert.issuer"></span>
                            <span x-show="cert.issuer && cert.year"> • </span>
                            <span x-text="cert.year"></span>
                        </div>
                    </li>
                </template>
            </ul>
        </div>

        <div x-show="hasItems(cv.languages, ['name'])">
            <h2 class="border-b border-slate-200 pb-1 text-[11px] font-bold uppercase tracking-[0.14em]" :style="`color: ${cv.design.accent_color}`">
                Bahasa
            </h2>
            <ul class="mt-2 space-y-1 text-[11.5px]">
                <template x-for="(lang, idx) in cv.languages" :key="idx">
                    <li x-show="lang.name" class="flex justify-between gap-2">
                        <span class="font-semibold text-slate-800" x-text="lang.name"></span>
                        <span class="text-slate-500" x-text="lang.level"></span>
                    </li>
                </template>
            </ul>
        </div>
    </div>
</div>
