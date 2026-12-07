export async function showPhotoPreview(file, form, preview) {
    if (preview.value?.startsWith('blob:')) URL.revokeObjectURL(preview.value);
    preview.value = null;
    if (!file) return;

    let photo = file;
    if (/image\/hei[cf]/i.test(file.type) || /\.hei[cf]$/i.test(file.name)) {
        const body = new FormData();
        body.append('image', file);
        const token = document.cookie.split('; ').find(cookie => cookie.startsWith('XSRF-TOKEN='));
        try {
            const response = await fetch('/posts/photo-preview', {
                method: 'POST',
                headers: { Accept: 'application/json', 'X-XSRF-TOKEN': decodeURIComponent(token?.slice(11) || '') },
                body,
            });
            if (!response.ok) throw new Error('Preview unavailable');
            photo = await response.blob();
        } catch {
            if (form.image === file) form.setError('image', 'Could not load the preview. Try selecting the photo again.');
            return;
        }
    }

    if (form.image === file) preview.value = URL.createObjectURL(photo);
}
