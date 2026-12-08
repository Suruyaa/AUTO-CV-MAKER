import { processProfilePhoto } from './image-helper';
import { exportCvPdf } from './pdf-export';

const STORAGE_KEY = 'cv_builder_state_v1';

export function createEmptyCv() {
    return {
        design: {
            template: 'modern-two-column',
            accent_color: '#1e3a5f',
            font: 'sans',
        },
        personal: {
            full_name: '',
            headline: '',
            email: '',
            phone: '',
            location: '',
            linkedin: '',
            website: '',
            summary: '',
            photo: '',
        },
        experiences: [
            {
                position: '',
                company: '',
                location: '',
                period: '',
                description: '',
            },
        ],
        educations: [
            {
                degree: '',
                institution: '',
                period: '',
                gpa: '',
                notes: '',
            },
        ],
        skills: [
            { name: '', level: 'Mahir' },
        ],
        projects: [],
        certifications: [],
        languages: [
            { name: 'Bahasa Indonesia', level: 'Aktif' },
        ],
    };
}

function deepMergeCv(saved) {
    const base = createEmptyCv();
    if (!saved || typeof saved !== 'object') {
        return base;
    }

    return {
        design: { ...base.design, ...(saved.design || {}) },
        personal: { ...base.personal, ...(saved.personal || {}) },
        experiences: Array.isArray(saved.experiences) ? saved.experiences : base.experiences,
        educations: Array.isArray(saved.educations) ? saved.educations : base.educations,
        skills: Array.isArray(saved.skills) ? saved.skills : base.skills,
        projects: Array.isArray(saved.projects) ? saved.projects : base.projects,
        certifications: Array.isArray(saved.certifications) ? saved.certifications : base.certifications,
        languages: Array.isArray(saved.languages) ? saved.languages : base.languages,
    };
}

export function registerCvBuilder(Alpine) {
    Alpine.data('cvBuilder', (config) => ({
        cv: createEmptyCv(),
        meta: config.meta,
        sampleData: config.sampleData,
        exportUrl: config.exportUrl,
        csrfToken: config.csrfToken,

        activeTab: 'personal',
        mobilePane: 'editor',
        zoomMode: 'auto',
        previewScale: 0.72,
        isExporting: false,
        saveStatus: 'Tersimpan otomatis',
        toast: { show: false, type: 'success', message: '' },
        toastTimer: null,
        saveTimer: null,
        newSkillName: '',
        newSkillLevel: 'Mahir',

        init() {
            this.loadFromStorage();

            this.$watch(
                'cv',
                () => {
                    this.scheduleSave();
                },
                { deep: true }
            );

            this.$nextTick(() => this.updatePreviewScale());
            window.addEventListener('resize', () => this.updatePreviewScale());
        },

        loadFromStorage() {
            try {
                const raw = localStorage.getItem(STORAGE_KEY);
                if (raw) {
                    this.cv = deepMergeCv(JSON.parse(raw));
                    return;
                }
            } catch {
                // Ignore corrupted storage
            }
            // Start with sample data on first visit so user immediately sees a complete live CV
            this.cv = deepMergeCv(JSON.parse(JSON.stringify(this.sampleData)));
        },

        scheduleSave() {
            this.saveStatus = 'Menyimpan...';
            clearTimeout(this.saveTimer);
            this.saveTimer = setTimeout(() => {
                try {
                    localStorage.setItem(STORAGE_KEY, JSON.stringify(this.cv));
                    this.saveStatus = 'Tersimpan otomatis';
                } catch {
                    this.saveStatus = 'Penyimpanan browser penuh';
                }
            }, 300);
        },

        notify(message, type = 'success') {
            clearTimeout(this.toastTimer);
            this.toast = { show: true, type, message };
            this.toastTimer = setTimeout(() => {
                this.toast.show = false;
            }, 3800);
        },

        loadSampleData() {
            const currentDesign = { ...this.cv.design };
            this.cv = deepMergeCv(JSON.parse(JSON.stringify(this.sampleData)));
            this.cv.design = currentDesign;
            this.notify('Contoh data CV berhasil diisi.');
        },

        resetAll() {
            if (!window.confirm('Kosongkan semua data CV? Draft saat ini akan dihapus.')) {
                return;
            }
            const currentDesign = { ...this.cv.design };
            this.cv = createEmptyCv();
            this.cv.design = currentDesign;
            localStorage.removeItem(STORAGE_KEY);
            this.notify('Formulir CV telah dikosongkan.');
        },

        async handlePhotoUpload(event) {
            const file = event.target.files?.[0];
            if (!file) return;

            try {
                this.cv.personal.photo = await processProfilePhoto(file);
                this.notify('Foto profil berhasil dipasang.');
            } catch (err) {
                this.notify(err.message || 'Gagal memproses foto.', 'error');
            } finally {
                event.target.value = '';
            }
        },

        removePhoto() {
            this.cv.personal.photo = '';
        },

        // Dynamic array helpers
        addExperience() {
            this.cv.experiences.push({
                position: '',
                company: '',
                location: '',
                period: '',
                description: '',
            });
        },
        removeExperience(index) {
            this.cv.experiences.splice(index, 1);
        },
        moveItem(listName, index, direction) {
            const list = this.cv[listName];
            const target = index + direction;
            if (target < 0 || target >= list.length) return;
            const [moved] = list.splice(index, 1);
            list.splice(target, 0, moved);
        },

        addEducation() {
            this.cv.educations.push({
                degree: '',
                institution: '',
                period: '',
                gpa: '',
                notes: '',
            });
        },
        removeEducation(index) {
            this.cv.educations.splice(index, 1);
        },

        addSkill() {
            const name = this.newSkillName.trim();
            if (!name) return;
            this.cv.skills.push({
                name,
                level: this.newSkillLevel || 'Mahir',
            });
            this.newSkillName = '';
        },
        removeSkill(index) {
            this.cv.skills.splice(index, 1);
        },

        addProject() {
            this.cv.projects.push({
                name: '',
                role: '',
                period: '',
                link: '',
                description: '',
            });
        },
        removeProject(index) {
            this.cv.projects.splice(index, 1);
        },

        addCertification() {
            this.cv.certifications.push({
                name: '',
                issuer: '',
                year: '',
            });
        },
        removeCertification(index) {
            this.cv.certifications.splice(index, 1);
        },

        addLanguage() {
            this.cv.languages.push({
                name: '',
                level: 'Menengah',
            });
        },
        removeLanguage(index) {
            this.cv.languages.splice(index, 1);
        },

        // Preview helpers
        splitBullets(text) {
            if (!text) return [];
            return String(text)
                .split(/\r?\n/)
                .map((line) => line.replace(/^[\s•\-*]+/, '').trim())
                .filter(Boolean);
        },

        hasItems(list, keys) {
            if (!Array.isArray(list) || list.length === 0) return false;
            return list.some((item) => keys.some((k) => String(item?.[k] || '').trim() !== ''));
        },

        get fontClass() {
            if (this.cv.design.font === 'serif') return 'font-serif';
            if (this.cv.design.font === 'clean') return 'font-[var(--font-clean)]';
            return 'font-sans';
        },

        updatePreviewScale() {
            const container = this.$refs.previewWrapper;
            if (!container) return;

            if (this.zoomMode === '100') {
                this.previewScale = 1;
                return;
            }
            if (this.zoomMode === '75') {
                this.previewScale = 0.75;
                return;
            }

            const availableWidth = Math.max(container.clientWidth - 48, 300);
            const scale = Math.min(availableWidth / 794, 0.92);
            this.previewScale = Math.max(0.36, Number(scale.toFixed(3)));
        },

        setZoom(mode) {
            this.zoomMode = mode;
            this.updatePreviewScale();
        },

        async downloadPdf() {
            if (!this.cv.personal.full_name.trim()) {
                this.activeTab = 'personal';
                this.mobilePane = 'editor';
                this.notify('Isi Nama Lengkap terlebih dahulu sebelum mengunduh PDF.', 'error');
                return;
            }

            this.isExporting = true;
            try {
                await exportCvPdf(this.exportUrl, this.csrfToken, this.cv);
                this.notify('CV PDF berhasil dibuat dan diunduh!');
            } catch (err) {
                this.notify(err.message || 'Gagal mengunduh PDF.', 'error');
            } finally {
                this.isExporting = false;
            }
        },
    }));
}
