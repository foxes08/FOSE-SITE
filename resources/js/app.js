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
        const filterButtons = [...clubDirectory.querySelectorAll('button[data-district]')];
        const clubCards = [...clubDirectory.querySelectorAll('[data-club-card]')];
        const resultCount = clubDirectory.querySelector('[data-club-result-count]');
        const emptyState = clubDirectory.querySelector('[data-club-empty]');
        const activeClasses = ['border-primary', 'bg-primary', 'text-on-primary', 'hover:text-on-primary'];
        const inactiveClasses = ['border-outline-variant', 'text-on-surface-variant', 'hover:border-primary', 'hover:text-primary'];
        let activeDistrict = 'all';

        const updateButtonState = () => {
            filterButtons.forEach((button) => {
                const isActive = button.dataset.district === activeDistrict;

                button.classList.toggle('bg-primary', isActive);
                button.classList.toggle('border-primary', isActive);
                button.classList.toggle('text-on-primary', isActive);
                button.classList.toggle('hover:text-on-primary', isActive);

                inactiveClasses.forEach((className) => button.classList.toggle(className, !isActive));
                activeClasses.forEach((className) => button.classList.toggle(className, isActive));
            });
        };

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

            if (emptyState) {
                emptyState.classList.toggle('hidden', visibleCount > 0);
            }
        };

        filterButtons.forEach((button) => {
            button.addEventListener('click', () => {
                activeDistrict = button.dataset.district || 'all';
                updateButtonState();
                applyClubFilters();
            });
        });

        searchInput?.addEventListener('input', applyClubFilters);
        updateButtonState();
        applyClubFilters();
    }
});
