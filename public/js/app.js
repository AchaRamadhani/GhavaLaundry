document.addEventListener('submit', (event) => {
    const message = event.target.getAttribute('data-confirm');
    if (message && !window.confirm(message)) {
        event.preventDefault();
    }
});

const addDetail = document.getElementById('add-detail');
const detailList = document.getElementById('detail-list');

if (addDetail && detailList) {
    addDetail.addEventListener('click', () => {
        const row = detailList.querySelector('.detail-row');
        const clone = row.cloneNode(true);
        clone.querySelectorAll('input, select').forEach((field) => {
            field.value = '';
        });
        detailList.appendChild(clone);
    });

    detailList.addEventListener('click', (event) => {
        if (!event.target.classList.contains('remove-detail')) {
            return;
        }

        if (detailList.querySelectorAll('.detail-row').length > 1) {
            event.target.closest('.detail-row').remove();
        }
    });
}
