document.addEventListener('DOMContentLoaded', () => {
    const search = document.getElementById('menuSearch');
    if (!search) return;
    search.addEventListener('input', () => {
        const term = search.value.toLowerCase();
        document.querySelectorAll('#menuGrid .searchable').forEach(card => {
            card.style.display = card.innerText.toLowerCase().includes(term) ? '' : 'none';
        });
    });
});
