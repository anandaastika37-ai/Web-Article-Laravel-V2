document.addEventListener('click', async (event) => {
    const button = event.target.closest('[data-toggle-url]');
    if (!button || button.disabled) return;

    button.disabled = true;
    try {
        const response = await fetch(button.dataset.toggleUrl, {
            method: 'POST',
            headers: {
                'Accept': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
            },
        });
        if (!response.ok) throw new Error(`HTTP ${response.status}`);

        const data = await response.json();
        const icon = button.querySelector('i');
        icon.classList.toggle('fa-solid', data.active);
        icon.classList.toggle('fa-regular', !data.active);

        const count = button.querySelector('[data-count]');
        if (count && data.count !== undefined) count.textContent = data.count;
    } catch (error) {
        console.error('Gagal like/save:', error);
    } finally {
        button.disabled = false;
    }
});
