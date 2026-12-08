/**
 * Send CV JSON state to Laravel DomPDF endpoint and trigger file download.
 */
export async function exportCvPdf(endpoint, csrfToken, cvPayload) {
    const response = await fetch(endpoint, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            Accept: 'application/pdf, application/json',
            'X-CSRF-TOKEN': csrfToken,
            'X-Requested-With': 'XMLHttpRequest',
        },
        body: JSON.stringify(cvPayload),
    });

    if (!response.ok) {
        let message = 'Gagal membuat PDF. Periksa kembali data CV Anda.';
        try {
            const errorJson = await response.json();
            if (errorJson?.message) {
                message = errorJson.message;
            }
            if (errorJson?.errors) {
                const firstKey = Object.keys(errorJson.errors)[0];
                if (firstKey && errorJson.errors[firstKey]?.[0]) {
                    message = errorJson.errors[firstKey][0];
                }
            }
        } catch {
            // Keep fallback message
        }
        throw new Error(message);
    }

    const blob = await response.blob();
    const disposition = response.headers.get('Content-Disposition') || '';
    const match = disposition.match(/filename="?([^";]+)"?/i);
    const filename = match?.[1] || 'CV-otomatis.pdf';

    const url = window.URL.createObjectURL(blob);
    const link = document.createElement('a');
    link.href = url;
    link.download = filename;
    document.body.appendChild(link);
    link.click();
    link.remove();
    window.URL.revokeObjectURL(url);
}
