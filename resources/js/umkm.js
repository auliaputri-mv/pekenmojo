import '../css/umkm.css';
const searchUMKM = document.getElementById('searchUMKM');
const filterKecamatan = document.getElementById('filterKecamatan');
const filterButtons = document.querySelectorAll('.filter-buttons button');
const umkmCards = document.querySelectorAll('.umkm-card');

let selectedCategory = 'Semua';

function filterUMKM() {
    const keyword = searchUMKM.value.toLowerCase();
    const kecamatan = filterKecamatan.value.toLowerCase();

    umkmCards.forEach(card => {
        const name = card.dataset.name;
        const category = card.dataset.category;
        const location = card.dataset.location.toLowerCase();

        const matchName = name.includes(keyword);
        const matchCategory = selectedCategory === 'Semua' ||
            category === selectedCategory;
        const matchLocation = !kecamatan ||
            location === kecamatan;

        card.style.display =
            matchName && matchCategory && matchLocation
            ? '' : 'none';
    });
}

searchUMKM.addEventListener('input', filterUMKM);
filterKecamatan.addEventListener('change', filterUMKM);

filterButtons.forEach(button => {
    button.addEventListener('click', () => {
        filterButtons.forEach(btn => btn.classList.remove('active'));

        button.classList.add('active');
        selectedCategory = button.dataset.category;

        filterUMKM();
    });
});
