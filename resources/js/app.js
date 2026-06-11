import './bootstrap';

document.addEventListener('DOMContentLoaded', async () => {
    document.body.classList.add('is-loading');
    window.requestAnimationFrame(() => {
        document.body.classList.remove('is-loading');
    });

    const revealItems = document.querySelectorAll('.scroll-reveal');

    revealItems.forEach((item, index) => {
        item.style.setProperty('--reveal-delay', `${Math.min(index * 80, 360)}ms`);
    });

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

    const siteNav = document.querySelector('[data-site-nav]');

    if (siteNav) {
        let lastScrollY = window.scrollY;
        let ticking = false;

        const updateSiteNav = () => {
            const currentScrollY = window.scrollY;
            const scrollDelta = currentScrollY - lastScrollY;

            if (currentScrollY < 80) {
                siteNav.classList.remove('is-hidden');
            } else if (scrollDelta > 8) {
                siteNav.classList.add('is-hidden');
            } else if (scrollDelta < -8) {
                siteNav.classList.remove('is-hidden');
            }

            lastScrollY = currentScrollY;
            ticking = false;
        };

        window.addEventListener(
            'scroll',
            () => {
                if (!ticking) {
                    window.requestAnimationFrame(updateSiteNav);
                    ticking = true;
                }
            },
            { passive: true },
        );
    }

    const transitionDuration = 180;
    const isModifiedClick = (event) =>
        event.metaKey || event.ctrlKey || event.shiftKey || event.altKey || event.button !== 0;

    document.addEventListener('click', (event) => {
        const link = event.target.closest('a');

        if (!link || isModifiedClick(event)) {
            return;
        }

        const href = link.getAttribute('href');

        if (!href || href.startsWith('#') || href.startsWith('mailto:') || href.startsWith('tel:') || href === 'javascript:void(0)') {
            return;
        }

        try {
            const url = new URL(link.href, window.location.href);

            if (url.origin !== window.location.origin) {
                return;
            }

            const currentUrl = new URL(window.location.href);

            if (url.pathname === currentUrl.pathname && url.search === currentUrl.search && url.hash === currentUrl.hash) {
                return;
            }

            const target = link.getAttribute('target');

            if (target && target !== '_self') {
                return;
            }

            event.preventDefault();
            document.body.classList.add('is-transitioning');
            window.setTimeout(() => {
                window.location.href = url.href;
            }, transitionDuration);
        } catch {
            return;
        }
    });

    const mobileNavRoot = document.querySelector('[data-mobile-nav-root]');

    if (mobileNavRoot) {
        const toggleButton = mobileNavRoot.querySelector('[data-mobile-nav-toggle]');
        const overlay = mobileNavRoot.querySelector('[data-mobile-nav-overlay]');
        const closeButtons = [...mobileNavRoot.querySelectorAll('[data-mobile-nav-close]')];
        const navLinks = [...mobileNavRoot.querySelectorAll('.mobile-nav-link')];

        const closeMobileNav = () => {
            toggleButton?.setAttribute('aria-expanded', 'false');
            overlay?.classList.add('hidden');
            overlay?.removeAttribute('data-open');
            document.body.classList.remove('overflow-hidden');
        };

        const openMobileNav = () => {
            toggleButton?.setAttribute('aria-expanded', 'true');
            overlay?.classList.remove('hidden');
            overlay?.setAttribute('data-open', 'true');
            document.body.classList.add('overflow-hidden');
        };

        toggleButton?.addEventListener('click', () => {
            const isExpanded = toggleButton.getAttribute('aria-expanded') === 'true';

            if (isExpanded) {
                closeMobileNav();
                return;
            }

            openMobileNav();
        });

        closeButtons.forEach((button) => button.addEventListener('click', closeMobileNav));
        navLinks.forEach((link) => link.addEventListener('click', closeMobileNav));

        document.addEventListener('keydown', (event) => {
            if (event.key === 'Escape') {
                closeMobileNav();
            }
        });
    }

    const clubDirectory = document.querySelector('[data-club-directory]');

    if (clubDirectory) {
        const searchInput = clubDirectory.querySelector('[data-club-search]');
        const filterRoot = clubDirectory.querySelector('[data-club-filter]');
        const filterTrigger = clubDirectory.querySelector('[data-club-filter-trigger]');
        const filterMenu = clubDirectory.querySelector('[data-club-filter-menu]');
        const filterLabel = clubDirectory.querySelector('[data-club-filter-label]');
        const filterOptions = [...clubDirectory.querySelectorAll('[data-club-filter-option]')];
        const filterSummary = clubDirectory.querySelector('[data-club-filter-summary]');
        const clubCards = [...clubDirectory.querySelectorAll('[data-club-card]')];
        const resultCount = clubDirectory.querySelector('[data-club-result-count]');
        const emptyState = clubDirectory.querySelector('[data-club-empty]');
        const pagination = clubDirectory.querySelector('[data-club-pagination]');
        const cardsPerPage = 8;
        let activeDistrict = 'all';

        const closeClubFilterMenu = () => {
            filterTrigger?.setAttribute('aria-expanded', 'false');
            filterMenu?.classList.add('hidden');
        };

        const openClubFilterMenu = () => {
            filterTrigger?.setAttribute('aria-expanded', 'true');
            filterMenu?.classList.remove('hidden');
        };

        const syncClubFilterUI = () => {
            filterOptions.forEach((option) => {
                const isActive = option.dataset.value === activeDistrict;

                option.classList.toggle('is-active', isActive);
                option.setAttribute('aria-selected', isActive ? 'true' : 'false');
            });

            if (filterLabel) {
                const activeOption = filterOptions.find((option) => option.dataset.value === activeDistrict);
                const optionText = activeOption?.querySelector('span')?.textContent?.trim();

                filterLabel.textContent = optionText || 'Semua Kecamatan';
            }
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

        filterTrigger?.addEventListener('click', () => {
            const isExpanded = filterTrigger.getAttribute('aria-expanded') === 'true';

            if (isExpanded) {
                closeClubFilterMenu();
                return;
            }

            openClubFilterMenu();
        });

        filterOptions.forEach((option) => {
            option.addEventListener('click', () => {
                activeDistrict = option.dataset.value || 'all';
                syncClubFilterUI();
                applyClubFilters();
                closeClubFilterMenu();
            });
        });

        document.addEventListener('click', (event) => {
            if (!filterRoot?.contains(event.target)) {
                closeClubFilterMenu();
            }
        });

        document.addEventListener('keydown', (event) => {
            if (event.key === 'Escape') {
                closeClubFilterMenu();
            }
        });

        searchInput?.addEventListener('input', applyClubFilters);
        syncClubFilterUI();
        applyClubFilters();
    }

    const fieldDirectory = document.querySelector('[data-field-directory]');

    if (fieldDirectory) {
        const searchInput = fieldDirectory.querySelector('[data-field-search]');
        const filterRoot = fieldDirectory.querySelector('[data-field-filter]');
        const filterTrigger = fieldDirectory.querySelector('[data-field-filter-trigger]');
        const filterMenu = fieldDirectory.querySelector('[data-field-filter-menu]');
        const filterLabel = fieldDirectory.querySelector('[data-field-filter-label]');
        const filterOptions = [...fieldDirectory.querySelectorAll('[data-field-filter-option]')];
        const filterSummary = fieldDirectory.querySelector('[data-field-filter-summary]');
        const fieldCards = [...fieldDirectory.querySelectorAll('[data-field-card]')];
        const resultCount = fieldDirectory.querySelector('[data-field-result-count]');
        const emptyState = fieldDirectory.querySelector('[data-field-empty]');
        const pagination = fieldDirectory.querySelector('[data-field-pagination]');
        const cardsPerPage = 6;
        let activeDistrict = 'all';

        const closeFieldFilterMenu = () => {
            filterTrigger?.setAttribute('aria-expanded', 'false');
            filterMenu?.classList.add('hidden');
        };

        const openFieldFilterMenu = () => {
            filterTrigger?.setAttribute('aria-expanded', 'true');
            filterMenu?.classList.remove('hidden');
        };

        const syncFieldFilterUI = () => {
            filterOptions.forEach((option) => {
                const isActive = option.dataset.value === activeDistrict;

                option.classList.toggle('is-active', isActive);
                option.setAttribute('aria-selected', isActive ? 'true' : 'false');
            });

            if (filterLabel) {
                const activeOption = filterOptions.find((option) => option.dataset.value === activeDistrict);
                const optionText = activeOption?.querySelector('span')?.textContent?.trim();

                filterLabel.textContent = optionText || 'Semua Kecamatan';
            }
        };

        const applyFieldFilters = () => {
            const keyword = (searchInput?.value || '').trim().toLowerCase();
            let visibleCount = 0;

            fieldCards.forEach((card) => {
                const matchesDistrict = activeDistrict === 'all' || card.dataset.district === activeDistrict;
                const matchesKeyword = !keyword || `${card.dataset.name} ${card.dataset.district}`.toLowerCase().includes(keyword);
                const isVisible = matchesDistrict && matchesKeyword;

                card.classList.toggle('hidden', !isVisible);

                if (isVisible) {
                    visibleCount += 1;
                }
            });

            if (resultCount) {
                resultCount.textContent = `Menampilkan ${visibleCount} lapangan`;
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

        filterTrigger?.addEventListener('click', () => {
            const isExpanded = filterTrigger.getAttribute('aria-expanded') === 'true';

            if (isExpanded) {
                closeFieldFilterMenu();
                return;
            }

            openFieldFilterMenu();
        });

        filterOptions.forEach((option) => {
            option.addEventListener('click', () => {
                activeDistrict = option.dataset.value || 'all';
                syncFieldFilterUI();
                applyFieldFilters();
                closeFieldFilterMenu();
            });
        });

        document.addEventListener('click', (event) => {
            if (!filterRoot?.contains(event.target)) {
                closeFieldFilterMenu();
            }
        });

        document.addEventListener('keydown', (event) => {
            if (event.key === 'Escape') {
                closeFieldFilterMenu();
            }
        });

        searchInput?.addEventListener('input', applyFieldFilters);
        syncFieldFilterUI();
        applyFieldFilters();
    }

    const newsDirectory = document.querySelector('[data-news-directory]');

    if (newsDirectory) {
        const newsCards = [...newsDirectory.querySelectorAll('[data-news-card]')];
        const resultCount = newsDirectory.querySelector('[data-news-result-count]');
        const emptyState = newsDirectory.querySelector('[data-news-empty]');
        const pagination = newsDirectory.querySelector('[data-news-pagination]');
        const cardsPerPage = 6;
        const visibleCount = newsCards.length;

        if (resultCount) {
            resultCount.textContent = `Menampilkan ${visibleCount} berita`;
        }

        if (emptyState) {
            emptyState.classList.toggle('hidden', visibleCount > 0);
        }

        if (pagination) {
            const shouldShowPagination = visibleCount > cardsPerPage;
            pagination.classList.toggle('hidden', !shouldShowPagination);
            pagination.classList.toggle('flex', shouldShowPagination);
        }
    }

    const mapContainers = [...document.querySelectorAll('[data-map]')];

    if (mapContainers.length > 0) {
        const { default: maplibregl } = await import('maplibre-gl');
        const tileStyle = {
            version: 8,
            sources: {
                osm: {
                    type: 'raster',
                    tiles: ['https://tile.openstreetmap.org/{z}/{x}/{y}.png'],
                    tileSize: 256,
                    attribution: '&copy; OpenStreetMap contributors',
                },
            },
            layers: [
                {
                    id: 'osm',
                    type: 'raster',
                    source: 'osm',
                },
            ],
        };

        mapContainers.forEach((container) => {
            const lat = Number(container.dataset.mapLat);
            const lng = Number(container.dataset.mapLng);
            const zoom = Number(container.dataset.mapZoom || 15);
            const title = container.dataset.mapTitle || 'Lokasi';
            const subtitle = container.dataset.mapSubtitle || '';

            if (!Number.isFinite(lat) || !Number.isFinite(lng)) {
                return;
            }

            const map = new maplibregl.Map({
                container,
                style: tileStyle,
                center: [lng, lat],
                zoom,
                attributionControl: true,
            });

            map.addControl(new maplibregl.NavigationControl({ visualizePitch: true }), 'top-right');

            const popupMarkup = `
                <div class="map-popup">
                    <div class="map-popup-title">${title}</div>
                    ${subtitle ? `<div class="map-popup-subtitle">${subtitle}</div>` : ''}
                </div>
            `;

            const popup = new maplibregl.Popup({ offset: 20 }).setHTML(popupMarkup);

            new maplibregl.Marker({ color: '#9e001f', scale: 1.1 })
                .setLngLat([lng, lat])
                .setPopup(popup)
                .addTo(map);

            map.on('load', () => {
                popup.addTo(map);
            });
        });
    }
});
