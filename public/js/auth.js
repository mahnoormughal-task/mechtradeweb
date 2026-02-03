/**
 * Auth Logic for MechTrade
 * Handles Secure Login/Signup with Hashing and Mock Database
 */

const DB_KEY = 'mechtrade_users';
const SESSION_KEY = 'mechtrade_session';

// --- Crypto Helpers ---

async function hashPassword(password) {
    const encoder = new TextEncoder();
    const data = encoder.encode(password);
    const hash = await crypto.subtle.digest('SHA-256', data);
    return Array.from(new Uint8Array(hash))
        .map(b => b.toString(16).padStart(2, '0'))
        .join('');
}

function applyUserPreferences() {
    const sessionJson = localStorage.getItem(SESSION_KEY);
    if (!sessionJson) return;
    let sessionUser;
    try {
        sessionUser = JSON.parse(sessionJson);
    } catch (e) {
        return;
    }
    const dbJson = localStorage.getItem(DB_KEY);
    if (!dbJson) return;
    let users;
    try {
        users = JSON.parse(dbJson);
    } catch (e) {
        return;
    }
    const fullUser = users.find(u => u.email === sessionUser.email);
    if (!fullUser) return;
    if (fullUser.theme) {
        const theme = fullUser.theme === 'light' ? 'light' : 'dark';
        document.documentElement.setAttribute('data-theme', theme);
    } else {
        document.documentElement.removeAttribute('data-theme');
    }
    if (fullUser.language) {
        document.documentElement.setAttribute('lang', fullUser.language);
    }
}

function getCurrentUserRecord() {
    const sessionJson = localStorage.getItem(SESSION_KEY);
    if (!sessionJson) return null;
    let sessionUser;
    try {
        sessionUser = JSON.parse(sessionJson);
    } catch (e) {
        return null;
    }
    const dbJson = localStorage.getItem(DB_KEY);
    if (!dbJson) return null;
    let users;
    try {
        users = JSON.parse(dbJson);
    } catch (e) {
        return null;
    }
    const index = users.findIndex(u => u.email === sessionUser.email);
    if (index === -1) return null;
    return { user: users[index], index, users, session: sessionUser };
}

function updateSessionFromUser(user) {
    const sessionUser = {
        name: user.name,
        email: user.email,
        role: user.role,
        loginTime: new Date().toISOString()
    };
    localStorage.setItem(SESSION_KEY, JSON.stringify(sessionUser));
}

function checkSession() {
    const sessionJson = localStorage.getItem(SESSION_KEY);
    if (!sessionJson) {
        if (window.location.pathname.includes('/dashboard')) {
            window.location.href = '/login';
        }
        return null;
    }
    let user;
    try {
        user = JSON.parse(sessionJson);
    } catch (e) {
        return null;
    }
    if (typeof applyUserPreferences === 'function') {
        applyUserPreferences();
    }
    if (window.location.pathname.includes('/login')) {
        window.location.href = '/dashboard';
    }
    return user;
}

// On page load
document.addEventListener('DOMContentLoaded', () => {
    checkSession();
});

// --- Auth Handling ---

async function handleSignUp(e) {
    e.preventDefault();

    const name = document.getElementById('signup-name').value;
    const email = document.getElementById('signup-email').value;
    const password = document.getElementById('signup-password').value;
    const confirm = document.getElementById('signup-confirm').value;
    const role = document.querySelector('input[name="role"]:checked').value;

    // Validation
    if (password.length < 8) {
        if (typeof showToast === 'function') showToast('Password must be at least 8 characters long.', 'error');
        else alert('Password must be at least 8 characters long.');
        return;
    }

    if (password !== confirm) {
        if (typeof showToast === 'function') showToast('Passwords do not match.', 'error');
        else alert('Passwords do not match.');
        return;
    }

    if (!email.includes('@') || !email.includes('.')) {
        if (typeof showToast === 'function') showToast('Please enter a valid email address.', 'error');
        else alert('Invalid Email.');
        return;
    }

    // Load Existing DB
    const db = JSON.parse(localStorage.getItem(DB_KEY) || '[]');

    // Check Duplicates
    if (db.some(u => u.email === email)) {
        if (typeof showToast === 'function') showToast('Email already in use. Please log in.', 'error');
        else alert('Email already exists.');
        return;
    }

    // Hash Password
    const passwordHash = await hashPassword(password);

    // Create User Object (No plain password stored)
    const newUser = {
        name,
        email,
        role,
        passwordHash,
        joined: new Date().toISOString()
    };

    // Save
    db.push(newUser);
    localStorage.setItem(DB_KEY, JSON.stringify(db));

    const sessionUser = {
        name: newUser.name,
        email: newUser.email,
        role: newUser.role,
        loginTime: new Date().toISOString()
    };
    localStorage.setItem(SESSION_KEY, JSON.stringify(sessionUser));

    if (typeof showToast === 'function') {
        showToast('Registration successful! Access your terminal through login.', 'success');
    } else {
        alert('Registration successful! Access your terminal through login.');
    }

    setTimeout(() => {
        // Toggle to login form instead of dashboard
        if (typeof toggleAuth === 'function') {
            toggleAuth('login');
            // Pre-fill login email for better UX
            const loginEmail = document.getElementById('login-email');
            if (loginEmail) loginEmail.value = email;
        } else {
            window.location.reload();
        }
    }, 1500);
}

async function handleLogin(e) {
    e.preventDefault();

    const email = document.getElementById('login-email').value;
    const password = document.getElementById('login-password').value;
    // const remember = document.getElementById('remember-me').checked; // Not implementing persistence for this mock

    // Load DB
    const db = JSON.parse(localStorage.getItem(DB_KEY) || '[]');

    // Find User
    const user = db.find(u => u.email === email);

    // 1. Not Registered
    if (!user) {
        if (typeof showModal === 'function') {
            showModal({
                title: 'Not Registered',
                message: 'You are not registered, please sign up first.',
                type: 'error',
                confirmText: 'OK'
            });
        } else {
            alert('You are not registered, please sign up first.');
        }
        return;
    }

    // Hash Input for comparison
    const inputHash = await hashPassword(password);

    // 2. Incorrect Password
    if (inputHash !== user.passwordHash) {
        if (typeof showModal === 'function') {
            showModal({
                title: 'Access Denied',
                message: 'Incorrect Password.',
                type: 'warning', // Orange warning as requested/implied style
                confirmText: 'Try Again'
            });
        } else {
            alert('Incorrect Password.');
        }
        return;
    }

    // 3. Success
    const sessionUser = {
        name: user.name,
        email: user.email,
        role: user.role,
        loginTime: new Date().toISOString()
    };
    localStorage.setItem(SESSION_KEY, JSON.stringify(sessionUser));

    if (typeof showToast === 'function') showToast('Login Successful! Redirecting...', 'success');

    // Short delay for visual feedback
    setTimeout(() => {
        window.location.href = '/dashboard';
    }, 1000);
}

// Handle Logout
function handleLogout() {
    if (confirm('Are you sure you want to logout?')) {
        localStorage.removeItem(SESSION_KEY);
        window.location.href = '/login';
    }
}

