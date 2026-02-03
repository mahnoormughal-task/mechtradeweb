/**
 * Dashboard Logic
 * Handles dynamic content rendering based on user role and navigation
 */

// State
let currentUser = null;
let currentRole = 'Customer';
let currentView = 'Overview'; // Default view

document.addEventListener('DOMContentLoaded', () => {
    // 1. Get User Session
    // Prioritize Laravel injected user
    if (window.laravelUser) {
        currentUser = window.laravelUser;
    } else {
        const userJson = localStorage.getItem('mechtrade_session');
        if (userJson) currentUser = JSON.parse(userJson);
    }

    if (!currentUser) return; // auth.js will redirect

    // currentUser = JSON.parse(userJson);
    currentRole = currentUser.role || 'Customer';

    // 2. Initial Render
    loadView('Overview');
    renderSidebar(currentRole);

    // 3. Update Header Info
    document.getElementById('user-greeting').textContent = `Hi, ${currentUser.name.split(' ')[0]}`;
    document.getElementById('profile-name').textContent = currentUser.name;
    document.getElementById('profile-role').innerText = currentRole;

    const sidebarToggle = document.getElementById('sidebar-toggle');
    const sidebar = document.querySelector('.dash-sidebar');
    if (sidebarToggle && sidebar) {
        sidebarToggle.addEventListener('click', () => {
            sidebar.classList.toggle('open');
        });
    }

    window.addEventListener('resize', () => {
        if (window.innerWidth > 1024 && sidebar && sidebar.classList.contains('open')) {
            sidebar.classList.remove('open');
        }
    });

    document.addEventListener('click', (e) => {
        if (window.innerWidth <= 1024 && sidebar && sidebar.classList.contains('open')) {
            const header = document.querySelector('.dashboard-header');
            const clickedInside = sidebar.contains(e.target) || (header && header.contains(e.target));
            if (!clickedInside) {
                sidebar.classList.remove('open');
            }
        }
    });
});

// --- View Loader ---
function loadView(viewName) {
    currentView = viewName;
    const container = document.getElementById('dashboard-dynamic-content');
    const headerTitle = document.getElementById('dash-title');

    // Update Header
    headerTitle.innerText = viewName === 'Overview' ? `${currentRole} Dashboard` : viewName;

    // Determine Template to Load
    let templateId = '';

    if (viewName === 'Overview') {
        templateId = `tpl-${currentRole}`; // e.g., tpl-Customer
    } else if (viewName === 'Settings') {
        templateId = 'tpl-Settings';
    } else if (viewName === 'My Orders') {
        templateId = 'tpl-My-Orders';
    } else if (viewName === 'My Listings') {
        templateId = 'tpl-My-Listings';
    } else if (viewName === 'Users') {
        templateId = 'tpl-Users';
    } else {
        // Fallback for un-implemented views
        container.innerHTML = `
            <div class="card" style="text-align:center; padding: 3rem;">
                <i class="fas fa-tools" style="font-size: 3rem; color: #333; margin-bottom: 1rem;"></i>
                <h3>${viewName}</h3>
                <p style="color: #666;">This feature is currently under development.</p>
            </div>
        `;
        return;
    }

    // Load Template
    const template = document.getElementById(templateId);
    if (!template) {
        console.warn(`Template ${templateId} not found.`);
        container.innerHTML = `<div class="card"><p>Error loading content.</p></div>`;
        return;
    }

    const clone = template.content.cloneNode(true);
    container.innerHTML = '';
    container.appendChild(clone);

    // Post-Render Logic (Populate Data)
    if (viewName === 'Users') {
        loadAdminUsers();
    }

    if (viewName === 'Settings' && currentUser) {
        const nameInput = container.querySelector('input[type="text"]');
        const emailInput = container.querySelector('input[type="email"]');
        if (nameInput) nameInput.value = currentUser.name;
        if (emailInput) emailInput.value = currentUser.email;
    }
}

// --- Data Loaders ---

function loadAdminUsers() {
    const tbody = document.getElementById('admin-users-body');
    if (!tbody) return;

    // Get Users from Mock DB
    const users = JSON.parse(localStorage.getItem('mechtrade_users') || '[]');

    if (users.length === 0) {
        tbody.innerHTML = '<tr><td colspan="5" style="text-align:center;">No users found.</td></tr>';
        return;
    }

    tbody.innerHTML = users.map(u => `
        <tr>
            <td>
                <div style="display:flex; align-items:center; gap:0.5rem;">
                    <div class="avatar-small" style="font-size:0.7rem;">${u.name.charAt(0)}</div>
                    ${u.name}
                </div>
            </td>
            <td>${u.email}</td>
            <td><span class="role-badge" style="font-size:0.75rem;">${u.role}</span></td>
            <td>${new Date(u.joined).toLocaleDateString()}</td>
            <td>
                <button class="btn-secondary small" onclick="alert('Action not implemented yet')">Manage</button>
            </td>
        </tr>
    `).join('');
}


// --- Sidebar Logic ---
function renderSidebar(role) {
    const nav = document.querySelector('.dash-nav');
    if (!nav) return;

    // Define links for each role
    const links = {
        'Customer': [
            { icon: 'fa-home', text: 'Overview', view: 'Overview' },
            { icon: 'fa-box', text: 'My Orders', view: 'My Orders' },
            { icon: 'fa-ticket-alt', text: 'Support', view: 'Support' }, // Placeholder
            { icon: 'fa-cog', text: 'Settings', view: 'Settings' }
        ],
        'Vendor': [
            { icon: 'fa-home', text: 'Overview', view: 'Overview' },
            { icon: 'fa-tag', text: 'My Listings', view: 'My Listings' },
            { icon: 'fa-file-contract', text: 'Contracts', view: 'Contracts' }, // Placeholder
            { icon: 'fa-chart-pie', text: 'Analytics', view: 'Analytics' }, // Placeholder
            { icon: 'fa-cog', text: 'Settings', view: 'Settings' }
        ],
        'Industry': [
            { icon: 'fa-home', text: 'Overview', view: 'Overview' },
            { icon: 'fa-project-diagram', text: 'Projects', view: 'Projects' },
            { icon: 'fa-users-cog', text: 'Contractors', view: 'Users' }, // Reusing Users view for demo
            { icon: 'fa-file-invoice', text: 'Invoices', view: 'Invoices' },
            { icon: 'fa-cog', text: 'Settings', view: 'Settings' }
        ],
        'Admin': [
            { icon: 'fa-home', text: 'Overview', view: 'Overview' },
            { icon: 'fa-users', text: 'Users', view: 'Users' },
            { icon: 'fa-shield-alt', text: 'Moderation', view: 'Moderation' },
            { icon: 'fa-money-bill', text: 'Revenue', view: 'Revenue' },
            { icon: 'fa-cog', text: 'Settings', view: 'Settings' }
        ]
    };

    const roleLinks = links[role] || links['Customer'];

    // Build HTML
    let html = '';
    roleLinks.forEach(link => {
        const isActive = link.view === 'Overview' ? 'active' : '';
        html += `<a href="#" class="${isActive}" data-view="${link.view}"><i class="fas ${link.icon}"></i> ${link.text}</a>`;
    });

    nav.innerHTML = html;

    // Attach click handlers
    const anchors = nav.querySelectorAll('a');
    anchors.forEach(a => {
        a.addEventListener('click', (e) => {
            e.preventDefault();

            // UI Toggle
            anchors.forEach(el => el.classList.remove('active'));
            a.classList.add('active');

            // Load View
            const view = a.getAttribute('data-view');
            loadView(view);

            if (window.innerWidth <= 1024) {
                const sidebar = document.querySelector('.dash-sidebar');
                if (sidebar && sidebar.classList.contains('open')) {
                    sidebar.classList.remove('open');
                }
            }
        });
    });
}
