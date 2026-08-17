(function () {
    const STORAGE_KEY = 'recentlyViewedGuest';
    const SESSION_FLAG_KEY = 'welcomeDrawerShown';
    const MAX_GUEST_ITEMS = 20;

    function getGuestIds() {
        try {
            return JSON.parse(localStorage.getItem(STORAGE_KEY)) || [];
        } catch (e) {
            return [];
        }
    }

    function setGuestIds(ids) {
        localStorage.setItem(STORAGE_KEY, JSON.stringify(ids));
    }

    function trackGuestView() {
        const marker = document.querySelector('[data-track-product-id]');
        if (!marker) return;

        const productId = parseInt(marker.dataset.trackProductId, 10);
        if (!productId) return;

        let ids = getGuestIds().filter((id) => id !== productId);
        ids.unshift(productId);
        ids = ids.slice(0, MAX_GUEST_ITEMS);
        setGuestIds(ids);
    }

    function mergeGuestHistoryIfAuthenticated() {
        const drawerEl = document.getElementById('welcome-drawer');
        const isAuthenticated = drawerEl && drawerEl.dataset.isAuthenticated === '1';
        if (!isAuthenticated) return;

        const ids = getGuestIds();
        if (!ids.length) return;

        const mergeUrl = drawerEl.dataset.welcomeDrawerMergeUrl;
        const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content;

        fetch(mergeUrl, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': csrfToken,
                Accept: 'application/json',
            },
            body: JSON.stringify({ ids }),
        })
            .then((res) => res.ok && localStorage.removeItem(STORAGE_KEY))
            .catch(() => {});
    }

    function initWelcomeDrawer() {
        const drawerEl = document.getElementById('welcome-drawer');
        if (!drawerEl) return;
        if (window.location.pathname !== '/shop') return;
        if (sessionStorage.getItem(SESSION_FLAG_KEY)) return;

        const dataUrl = new URL(drawerEl.dataset.welcomeDrawerDataUrl, window.location.origin);
        const isAuthenticated = drawerEl.dataset.isAuthenticated === '1';

        if (!isAuthenticated) {
            getGuestIds().forEach((id) => dataUrl.searchParams.append('ids[]', id));
        }

        fetch(dataUrl, { headers: { Accept: 'application/json' } })
            .then((res) => res.json())
            .then((data) => renderDrawer(drawerEl, data))
            .catch(() => {});
    }

    function renderDrawer(drawerEl, data) {
        const greetingEl = drawerEl.querySelector('[data-drawer-greeting]');
        const subtextEl = drawerEl.querySelector('[data-drawer-subtext]');
        const continueSection = drawerEl.querySelector('[data-section="continue-shopping"]');
        const similarSection = drawerEl.querySelector('[data-section="similar-styles"]');
        const trendingSection = drawerEl.querySelector('[data-section="trending"]');

        if (data.is_first_time) {
            greetingEl.textContent = 'Welcome to our store';
            subtextEl.textContent = 'Explore handcrafted jewellery made for every occasion — here are a few pieces to start with.';
            subtextEl.hidden = false;

            renderCarousel(drawerEl, 'trending', data.trending);
            trendingSection.hidden = data.trending.length === 0;
            setupCarouselArrows(drawerEl, 'trending');
        } else {
            greetingEl.textContent = data.user_name ? `Welcome back, ${data.user_name}!` : 'Welcome back!';
            subtextEl.hidden = true;

            renderCarousel(drawerEl, 'continue-shopping', data.recently_viewed);
            continueSection.hidden = data.recently_viewed.length === 0;
            setupCarouselArrows(drawerEl, 'continue-shopping');

            renderCarousel(drawerEl, 'similar-styles', data.similar_styles);
            similarSection.hidden = data.similar_styles.length === 0;
            setupCarouselArrows(drawerEl, 'similar-styles');
        }

        openDrawer(drawerEl);
        sessionStorage.setItem(SESSION_FLAG_KEY, '1');
    }

    function renderCarousel(drawerEl, key, products) {
        const container = drawerEl.querySelector(`[data-carousel="${key}"]`);
        if (!container) return;

        container.innerHTML = products
            .map(
                (p) => `
                <a href="${p.url}" class="group flex-none w-32 block">
                    <div class="w-32 h-32 rounded-xl overflow-hidden bg-gray-50 border border-gray-100 mb-2 shadow-sm transition-all duration-300 ease-out group-hover:shadow-xl group-hover:-translate-y-1">
                        ${p.image ? `<img src="${p.image}" alt="${escapeHtml(p.name)}" loading="lazy" class="w-full h-full object-cover transition-transform duration-500 ease-out group-hover:scale-110">` : ''}
                    </div>
                    <p class="text-xs text-gray-700 truncate">${escapeHtml(p.name)}</p>
                    <p class="text-sm font-semibold text-brand">₹${Number(p.price).toLocaleString('en-IN')}</p>
                </a>`
            )
            .join('');
    }
function setupCarouselArrows(drawerEl, key) {
        const container = drawerEl.querySelector(`[data-carousel="${key}"]`);
        const prevBtn = drawerEl.querySelector(`[data-carousel-prev="${key}"]`);
        const nextBtn = drawerEl.querySelector(`[data-carousel-next="${key}"]`);
        if (!container || !prevBtn || !nextBtn) return;

        const scrollAmount = () => container.clientWidth * 0.85;

        prevBtn.onclick = () => container.scrollBy({ left: -scrollAmount(), behavior: 'smooth' });
        nextBtn.onclick = () => container.scrollBy({ left: scrollAmount(), behavior: 'smooth' });

        container.onscroll = () => updateArrowVisibility(container, prevBtn, nextBtn);

        requestAnimationFrame(() => updateArrowVisibility(container, prevBtn, nextBtn));
    }

    function updateArrowVisibility(container, prevBtn, nextBtn) {
        const canScroll = container.scrollWidth > container.clientWidth + 4;

        if (!canScroll) {
            prevBtn.classList.add('hidden');
            prevBtn.classList.remove('flex');
            nextBtn.classList.add('hidden');
            nextBtn.classList.remove('flex');
            return;
        }

        const atStart = container.scrollLeft <= 4;
        const atEnd = container.scrollLeft + container.clientWidth >= container.scrollWidth - 4;

        prevBtn.classList.toggle('hidden', atStart);
        prevBtn.classList.toggle('flex', !atStart);
        nextBtn.classList.toggle('hidden', atEnd);
        nextBtn.classList.toggle('flex', !atEnd);
    }
    function escapeHtml(str) {
        const div = document.createElement('div');
        div.textContent = str;
        return div.innerHTML;
    }

    function openDrawer(drawerEl) {
        drawerEl.classList.remove('invisible', 'pointer-events-none');
        drawerEl.setAttribute('aria-hidden', 'false');
        requestAnimationFrame(() => {
            drawerEl.querySelector('[data-drawer-backdrop]').classList.remove('opacity-0');
            drawerEl.querySelector('[data-drawer-backdrop]').classList.add('opacity-100');
            drawerEl.querySelector('[data-drawer-panel]').classList.remove('translate-x-full');
        });
    }

    function closeDrawer(drawerEl) {
        drawerEl.querySelector('[data-drawer-backdrop]').classList.add('opacity-0');
        drawerEl.querySelector('[data-drawer-backdrop]').classList.remove('opacity-100');
        drawerEl.querySelector('[data-drawer-panel]').classList.add('translate-x-full');
        drawerEl.setAttribute('aria-hidden', 'true');
        setTimeout(() => {
            drawerEl.classList.add('invisible', 'pointer-events-none');
        }, 300);
    }

    document.addEventListener('DOMContentLoaded', function () {
        trackGuestView();
        mergeGuestHistoryIfAuthenticated();
        initWelcomeDrawer();

        const drawerEl = document.getElementById('welcome-drawer');
        if (drawerEl) {
            drawerEl.querySelectorAll('[data-drawer-close]').forEach((el) => {
                el.addEventListener('click', () => closeDrawer(drawerEl));
            });
        }
    });
})();