// Toast Notification System
function showToast(message, type = 'success', duration = 4000) {
    let container = document.querySelector('.toast-container');
    if (!container) {
        container = document.createElement('div');
        container.className = 'toast-container';
        document.body.appendChild(container);
    }

    const toast = document.createElement('div');
    toast.className = `toast ${type}`;

    let iconClass = 'fa-info-circle';
    if (type === 'success') iconClass = 'fa-check-circle';
    if (type === 'error') iconClass = 'fa-exclamation-circle';
    if (type === 'warning') iconClass = 'fa-exclamation-triangle';
    if (type === 'loading') iconClass = 'fa-spinner';

    toast.innerHTML = `
        <div class="toast-content">
            <i class="fas ${iconClass} toast-icon"></i>
            <span>${message}</span>
        </div>
        <button class="toast-close" onclick="this.parentElement.remove()">&times;</button>
    `;

    container.appendChild(toast);

    // Auto dismiss if not loading
    if (type !== 'loading') {
        setTimeout(() => {
            if (toast && toast.parentElement) {
                toast.style.animation = 'fadeOutRight 0.5s forwards';
                toast.addEventListener('animationend', () => {
                    if (toast.parentElement) toast.remove();
                });
            }
        }, duration);
    }

    // Return remove function for manual dismissal (useful for loading toasts)
    return () => {
        if (toast && toast.parentElement) toast.remove();
    };
}

// Modal System
function showModal({ title, message, type = 'info', confirmText = 'OK', cancelText = 'Cancel', onConfirm = null }) {
    // Remove existing modals
    const existing = document.querySelector('.modal-overlay');
    if (existing) existing.remove();

    const overlay = document.createElement('div');
    overlay.className = 'modal-overlay';

    const card = document.createElement('div');
    card.className = `modal-card ${type}`;

    let icon = '<i class="fas fa-info-circle"></i>';
    if (type === 'confirmation') icon = '<i class="fas fa-question-circle" style="color:var(--primary-color)"></i>';
    if (type === 'session') icon = '<i class="fas fa-lock" style="color:#ff6b00"></i>';
    if (type === 'permission') icon = '<i class="fas fa-shield-alt" style="color:#74c0fc"></i>';

    let buttons = '';

    if (type === 'session') {
        // Session expired: only login button, no cancel
        buttons = `<button class="modal-btn primary" id="modal-confirm">Log In Again</button>`;
    } else if (onConfirm) {
        // Confirmation/Permission: Two buttons
        buttons = `
            <button class="modal-btn secondary" id="modal-cancel">${cancelText}</button>
            <button class="modal-btn primary" id="modal-confirm">${confirmText}</button>
        `;
    } else {
        // Info: One button
        buttons = `<button class="modal-btn primary" id="modal-confirm">${confirmText}</button>`;
    }

    card.innerHTML = `
        <div class="modal-header">
            <h3>${icon} ${title}</h3>
        </div>
        <div class="modal-body">
            <p>${message}</p>
        </div>
        <div class="modal-actions">
            ${buttons}
        </div>
    `;

    overlay.appendChild(card);
    document.body.appendChild(overlay);

    // Event Listeners
    const confirmBtn = card.querySelector('#modal-confirm');
    const cancelBtn = card.querySelector('#modal-cancel');

    if (confirmBtn) {
        confirmBtn.addEventListener('click', () => {
            if (onConfirm) onConfirm();
            overlay.remove();
        });
    }

    if (cancelBtn) {
        cancelBtn.addEventListener('click', () => {
            overlay.remove();
        });
    }

    // Close on outside click (unless session expired)
    if (type !== 'session') {
        overlay.addEventListener('click', (e) => {
            if (e.target === overlay) overlay.remove();
        });
    }
}

document.addEventListener('DOMContentLoaded', () => {

    const header = document.querySelector('header');
    if (header && !header.classList.contains('dashboard-header')) {
        const mobileToggle = header.querySelector('.mobile-toggle');
        const navLinks = header.querySelector('.nav-links');
        if (mobileToggle && navLinks) {
            mobileToggle.addEventListener('click', () => {
                navLinks.classList.toggle('open');
            });
            navLinks.querySelectorAll('a').forEach(link => {
                link.addEventListener('click', () => {
                    navLinks.classList.remove('open');
                });
            });
        }
    }

    // Intersection Observer for scroll animations
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('active', 'show'); // Support both reveal (active) and old hidden (show)
            }
        });
    }, { threshold: 0.1 });

    const animatedElements = document.querySelectorAll('.hidden, .reveal');
    animatedElements.forEach((el) => observer.observe(el));

    // Simple smooth scroll for nav links
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function (e) {
            e.preventDefault();
            document.querySelector(this.getAttribute('href')).scrollIntoView({
                behavior: 'smooth'
            });
        });
    });

    // Stats Counter Animation
    const stats = document.querySelectorAll('.stat-item h2');
    let started = false;

    function startCount(el) {
        const target = +el.getAttribute('data-target');
        const count = 0; // Always start from 0
        const duration = 2000; // 2 seconds
        const step = (target / duration) * 20;

        function update() {
            const current = +el.innerText.replace('+', '') || 0;
            if (current < target) {
                el.innerText = Math.ceil(current + step);
                setTimeout(update, 20);
            } else {
                el.innerText = target + (el.innerText.includes('%') ? '%' : '+');
            }
        }
        update();
    }

    const statsSection = document.querySelector('.stats-section');
    if (statsSection) {
        const statsObserver = new IntersectionObserver((entries) => {
            if (entries[0].isIntersecting && !started) {
                stats.forEach(stat => startCount(stat));
                started = true;
            }
        }, { threshold: 0.5 });
        statsObserver.observe(statsSection);
    }

    // FAQ Accordion
    const faqItems = document.querySelectorAll('.faq-item');
    faqItems.forEach(item => {
        const question = item.querySelector('.faq-question');
        question.addEventListener('click', () => {
            // Close others
            faqItems.forEach(otherItem => {
                if (otherItem !== item) otherItem.classList.remove('active');
            });
            item.classList.toggle('active');
        });
    });

    // Marketplace Logic
    const searchInput = document.getElementById('search-input');
    const priceRange = document.getElementById('price-range');
    const priceVal = document.getElementById('price-val');
    const catCheckboxes = document.querySelectorAll('.filter-cat');
    const condCheckboxes = document.querySelectorAll('.filter-cond');
    const productGrid = document.getElementById('product-grid');

    if (productGrid) {
        const cards = productGrid.querySelectorAll('.listing-card');

        function filterProducts() {
            const searchText = searchInput.value.toLowerCase();
            const maxPrice = +priceRange.value;

            // Get selected categories
            const selectedCats = Array.from(catCheckboxes)
                .filter(cb => cb.checked).map(cb => cb.value);

            // Get selected conditions
            const selectedConds = Array.from(condCheckboxes)
                .filter(cb => cb.checked).map(cb => cb.value);

            cards.forEach(card => {
                const title = card.querySelector('.listing-title').innerText.toLowerCase();
                const price = +card.getAttribute('data-price');
                const cat = card.getAttribute('data-cat');
                const cond = card.getAttribute('data-cond');

                let matchSearch = title.includes(searchText);
                let matchPrice = price <= maxPrice;
                let matchCat = selectedCats.length === 0 || selectedCats.includes(cat);
                let matchCond = selectedConds.length === 0 || selectedConds.includes(cond);

                if (matchSearch && matchPrice && matchCat && matchCond) {
                    card.style.display = 'block';
                } else {
                    card.style.display = 'none';
                }
            });
        }

        // Event Listeners
        searchInput.addEventListener('input', filterProducts);

        priceRange.addEventListener('input', () => {
            priceVal.innerText = '$' + (+priceRange.value).toLocaleString();
            filterProducts();
        });

        catCheckboxes.forEach(cb => cb.addEventListener('change', filterProducts));
        condCheckboxes.forEach(cb => cb.addEventListener('change', filterProducts));
    }
});


function filterActivity(type) {
    // Update active button
    document.querySelectorAll('.activity-filter-btn').forEach(btn => {
        btn.classList.remove('active');
        // Match button text or onclick attribute value to highlight correct button
        const onclickVal = btn.getAttribute('onclick');
        if (onclickVal && onclickVal.includes(`'${type}'`)) {
            btn.classList.add('active');
        }
    });

    // Filter cards
    const cards = document.querySelectorAll('.activity-card');
    cards.forEach(card => {
        if (type === 'all' || card.getAttribute('data-type') === type) {
            card.style.display = 'flex';
            card.style.animation = 'none'; // Reset animation
            card.offsetHeight; /* trigger reflow */
            card.style.animation = 'fadeInUp 0.5s forwards';
        } else {
            card.style.display = 'none';
        }
    });
}

// Add animation keyframes if not exists
if (!document.getElementById('activity-animations')) {
    const style = document.createElement('style');
    style.id = 'activity-animations';
    style.innerHTML = `
        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
    `;
    document.head.appendChild(style);
}
