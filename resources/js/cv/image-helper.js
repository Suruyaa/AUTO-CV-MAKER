/**
 * Resize and compress uploaded profile photo into a lightweight JPEG base64 Data URL
 * so it stays fast in localStorage and clean inside DomPDF.
 */
export function processProfilePhoto(file, maxSize = 400, quality = 0.85) {
    return new Promise((resolve, reject) => {
        if (!file || !file.type.startsWith('image/')) {
            reject(new Error('File harus berupa gambar (PNG, JPG, atau WebP).'));
            return;
        }

        if (file.size > 8 * 1024 * 1024) {
            reject(new Error('Ukuran file maksimal 8 MB.'));
            return;
        }

        const reader = new FileReader();
        reader.onerror = () => reject(new Error('Gagal membaca file gambar.'));
        reader.onload = (event) => {
            const img = new Image();
            img.onerror = () => reject(new Error('Gambar tidak valid atau rusak.'));
            img.onload = () => {
                const canvas = document.createElement('canvas');
                const size = Math.min(img.width, img.height);
                const sx = (img.width - size) / 2;
                const sy = (img.height - size) / 2;
                const target = Math.min(size, maxSize);

                canvas.width = target;
                canvas.height = target;

                const ctx = canvas.getContext('2d');
                ctx.fillStyle = '#ffffff';
                ctx.fillRect(0, 0, target, target);
                ctx.drawImage(img, sx, sy, size, size, 0, 0, target, target);

                resolve(canvas.toDataURL('image/jpeg', quality));
            };
            img.src = event.target.result;
        };
        reader.readAsDataURL(file);
    });
}
