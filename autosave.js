document.querySelectorAll('.editable').forEach(el => {
    el.addEventListener('change', () => {
        const id = el.dataset.id;
        const field = el.dataset.field;
        const value = el.value;

        fetch('autosave.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ id, field, value })
        })
        .then(res => res.json())
        .then(response => {
            if(response.status === 'success') {
                el.classList.add('saved');
                setTimeout(() => el.classList.remove('saved'), 1000);
            } else {
                alert('Gagal menyimpan: ' + (response.message || 'Error tidak diketahui'));
            }
        })
        .catch(err => {
            console.error('Gagal auto-save:', err);
            alert('Gagal menghubungi server');
        });
    });
});
