import './bootstrap';

document.addEventListener('DOMContentLoaded', () => {
    const revealItems = document.querySelectorAll('.scroll-reveal');

    if (!('IntersectionObserver' in window)) {
        revealItems.forEach((item) => item.classList.add('visible'));
        return;
    }

    const observer = new IntersectionObserver(
        (entries) => {
            entries.forEach((entry) => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('visible');
                    observer.unobserve(entry.target);
                }
            });
        },
        { threshold: 0.15 },
    );

    revealItems.forEach((item) => observer.observe(item));

    const progressBar = document.getElementById('progress-bar');

    if (progressBar) {
        window.addEventListener('scroll', () => {
            const scrollTop = document.body.scrollTop || document.documentElement.scrollTop;
            const height = document.documentElement.scrollHeight - document.documentElement.clientHeight;
            const progress = height > 0 ? (scrollTop / height) * 100 : 0;

            progressBar.style.width = `${progress}%`;
        });
    }

    const clubDirectory = document.querySelector('[data-club-directory]');

    if (clubDirectory) {
        const searchInput = clubDirectory.querySelector('[data-club-search]');
        const filterSelect = clubDirectory.querySelector('[data-club-filter-select]');
        const filterSummary = clubDirectory.querySelector('[data-club-filter-summary]');
        const clubCards = [...clubDirectory.querySelectorAll('[data-club-card]')];
        const resultCount = clubDirectory.querySelector('[data-club-result-count]');
        const emptyState = clubDirectory.querySelector('[data-club-empty]');
        const pagination = clubDirectory.querySelector('[data-club-pagination]');
        const cardsPerPage = 8;
        let activeDistrict = 'all';

        const applyClubFilters = () => {
            const keyword = (searchInput?.value || '').trim().toLowerCase();
            let visibleCount = 0;

            clubCards.forEach((card) => {
                const matchesDistrict = activeDistrict === 'all' || card.dataset.district === activeDistrict;
                const matchesKeyword = !keyword || `${card.dataset.name} ${card.dataset.district}`.toLowerCase().includes(keyword);
                const isVisible = matchesDistrict && matchesKeyword;

                card.classList.toggle('hidden', !isVisible);

                if (isVisible) {
                    visibleCount += 1;
                }
            });

            if (resultCount) {
                resultCount.textContent = `Menampilkan ${visibleCount} klub`;
            }

            if (filterSummary) {
                filterSummary.textContent = activeDistrict === 'all' ? 'Semua kecamatan' : `Kecamatan ${activeDistrict}`;
            }

            if (emptyState) {
                emptyState.classList.toggle('hidden', visibleCount > 0);
            }

            if (pagination) {
                const shouldShowPagination = visibleCount > cardsPerPage;
                pagination.classList.toggle('hidden', !shouldShowPagination);
                pagination.classList.toggle('flex', shouldShowPagination);
            }
        };

        filterSelect?.addEventListener('change', () => {
            activeDistrict = filterSelect.value || 'all';
            applyClubFilters();
        });

        searchInput?.addEventListener('input', applyClubFilters);
        applyClubFilters();
    }
});
