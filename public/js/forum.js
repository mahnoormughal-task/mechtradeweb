/**
 * Forum Logic for MechTrade
 * Handles Posts, Comments, and Category Filtering via LocalStorage
 */

const FORUM_KEY = 'mechtrade_forum_posts';

// Initial Mock Data to populate forum if empty
const INITIAL_POSTS = [
    {
        id: 1709238471112,
        title: "Best practice for CNC maintenance during winter?",
        category: "Industrial",
        author: "John Engineer",
        role: "Engineer",
        date: "2025-12-10T09:30:00.000Z",
        content: "We are facing some issues with hydraulic fluidity in our unheated workshop. What additives do you recommend for standard mineral oils below 5C?",
        replies: [
            { author: "FluidExpert", role: "Vendor", date: "2025-12-10T10:15:00.000Z", text: "You should look into ISO VG 32 grades with high viscosity index. We supply a winter additive 'ThermolX'." }
        ],
        views: 145
    },
    {
        id: 1709324872223,
        title: "Looking for reliable Steel Sheet suppliers in NY",
        category: "Materials",
        author: "BuildCorp",
        role: "Customer",
        date: "2026-01-05T14:20:00.000Z",
        content: "Need 500 sheets of Grade 304 Stainless, 2mm thickness. Urgent requirement for a project starting next week.",
        replies: [],
        views: 32
    }
];

// Initialize Data
function initForum() {
    if (!localStorage.getItem(FORUM_KEY)) {
        localStorage.setItem(FORUM_KEY, JSON.stringify(INITIAL_POSTS));
    }
}

// Get Posts
function getPosts() {
    initForum();
    return JSON.parse(localStorage.getItem(FORUM_KEY));
}

// Save Posts
function savePosts(posts) {
    localStorage.setItem(FORUM_KEY, JSON.stringify(posts));
}

// Render Posts Feed (Home)
function loadPosts(categoryFilter = 'All', searchQuery = '') {
    const feed = document.getElementById('posts-feed');
    if (!feed) return;

    let posts = getPosts();

    // Filter
    if (categoryFilter !== 'All') {
        posts = posts.filter(p => p.category === categoryFilter);
    }

    // Search matches
    if (searchQuery) {
        const lowerQ = searchQuery.toLowerCase();
        posts = posts.filter(p =>
            p.title.toLowerCase().includes(lowerQ) ||
            p.content.toLowerCase().includes(lowerQ)
        );
    }

    // Sort Newest
    const sortMode = document.getElementById('sort-posts')?.value || 'newest';
    if (sortMode === 'newest') {
        posts.sort((a, b) => new Date(b.date) - new Date(a.date));
    } else {
        posts.sort((a, b) => b.views - a.views); // Mock popularity by views
    }

    feed.innerHTML = '';

    if (posts.length === 0) {
        feed.innerHTML = '<div class="no-posts">No discussions found. Be the first to post!</div>';
        return;
    }

    posts.forEach(post => {
        const card = document.createElement('div');
        card.className = 'forum-card';
        // Make card clickable but exclude buttons
        card.onclick = (e) => {
            if (e.target.closest('.delete-btn')) return;
            window.location.href = `forum-post.html?id=${post.id}`;
        };

        const dateStr = new Date(post.date).toLocaleDateString();

        // Check Ownership
        const currentUser = typeof checkSession === 'function' ? checkSession() : null;
        const isOwner = currentUser && (currentUser.name === post.author || currentUser.email === post.authorEmail); // Checking name as fallback for mock

        const deleteButton = isOwner ?
            `<button class="delete-btn" onclick="deletePost(event, ${post.id})"><i class="fas fa-trash"></i></button>`
            : '';

        card.innerHTML = `
            <div class="card-left">
                <div class="avatar-small">${post.author[0]}</div>
                <div class="vote-arrows">
                    <i class="fas fa-chevron-up"></i>
                    <span>${post.replies.length * 5 + 2}</span>
                </div>
            </div>
            <div class="card-content">
                <div class="card-meta">
                    <span class="category-tag ${post.category.toLowerCase()}">${post.category}</span>
                    <span class="meta-text">Posted by <span class="author-name">${post.author}</span> • ${dateStr}</span>
                    <div style="margin-left:auto;">${deleteButton}</div>
                </div>
                <h3>${post.title}</h3>
                <p>${post.content.substring(0, 150)}...</p>
                <div class="card-footer">
                    <span><i class="fas fa-comment-alt"></i> ${post.replies.length} Replies</span>
                    <span><i class="fas fa-eye"></i> ${post.views} Views</span>
                </div>
            </div>
        `;
        feed.appendChild(card);
    });
}

// Delete Post
function deletePost(e, postId) {
    if (e) e.stopPropagation();

    // Custom Confirmation Modal
    if (typeof showModal === 'function') {
        showModal({
            title: 'Delete Discussion',
            message: 'Are you sure you want to delete this discussion? This action cannot be undone.',
            type: 'warning',
            confirmText: 'Delete',
            cancelText: 'Cancel',
            onConfirm: () => {
                performDelete(postId);
            }
        });
    } else {
        if (confirm('Delete this post?')) {
            performDelete(postId);
        }
    }
}

function performDelete(postId) {
    let posts = getPosts();
    posts = posts.filter(p => p.id != postId); // Loose equality important if IDs are string/num mixed
    savePosts(posts);

    if (typeof showToast === 'function') showToast('Discussion deleted.', 'success');

    // Refresh View
    loadPosts();
}

// Handle Category Click
function filterPosts(category) {
    // Update active UI
    document.querySelectorAll('.filter-list li').forEach(li => li.classList.remove('active'));
    event.currentTarget.classList.add('active');

    // Reload
    loadPosts(category, document.getElementById('forum-search').value);
}

// Search
function searchPosts() {
    const query = document.getElementById('forum-search').value;
    const activeCat = document.querySelector('.filter-list li.active')?.innerText.split(' ')[1] || 'All';
    // This splitting is a bit brittle, simplified:
    // Ideally we store active category in a variable. 
    // For now, let's just search Globally or re-implement filter properly.
    // Let's Search ALL for better UX or just refresh current view.
    loadPosts('All', query);
}

// Create Post
function handleCreatePost(e) {
    e.preventDefault();
    
    let user = null;
    if (typeof window.laravelUser !== 'undefined') {
        user = window.laravelUser;
    } else if (typeof checkSession === 'function') {
        user = checkSession();
    }
    
    if (!user) return;

    const title = document.getElementById('post-title').value;
    const category = document.getElementById('post-category').value;
    const content = document.getElementById('post-content').value;

    const newPost = {
        id: Date.now(),
        title,
        category,
        content,
        author: user.name,
        role: user.role,
        date: new Date().toISOString(),
        replies: [],
        views: 0
    };

    const posts = getPosts();
    posts.unshift(newPost); // Add to top
    savePosts(posts);

    window.location.href = '/forum';
}

// Load Details
function loadPostDetails(id) {
    const posts = getPosts();
    const post = posts.find(p => p.id == id); // Loose equality for string/number match

    if (!post) {
        document.getElementById('post-detail-container').innerHTML = 'Post not found.';
        return;
    }

    // Increment View (Mock)
    post.views++;
    savePosts(posts);

    const container = document.getElementById('post-detail-container');
    container.innerHTML = `
        <div class="forum-detail-card">
            <div class="detail-header">
                <span class="category-tag ${post.category.toLowerCase()}">${post.category}</span>
                <h1>${post.title}</h1>
                <div class="detail-meta">
                    <div class="avatar-small">${post.author[0]}</div>
                    <div class="meta-info">
                        <span class="author">${post.author}</span>
                        <span class="role-badge-small">${post.role}</span>
                        <span class="date">${new Date(post.date).toLocaleString()}</span>
                    </div>
                </div>
            </div>
            <div class="detail-body">
                ${post.content.replace(/\n/g, '<br>')}
            </div>
        </div>
    `;

    renderComments(post.replies);
}

// Render Comments
function renderComments(replies) {
    const list = document.getElementById('comments-list');
    list.innerHTML = '';

    if (!replies || replies.length === 0) {
        list.innerHTML = '<p style="color:#777;">No replies yet. Be the first to respond.</p>';
        return;
    }

    replies.forEach(reply => {
        const item = document.createElement('div');
        item.className = 'comment-item';
        item.innerHTML = `
            <div class="comment-avatar">
                <div class="avatar-small">${reply.author[0]}</div>
            </div>
            <div class="comment-body">
                <div class="comment-meta">
                    <span class="author">${reply.author}</span>
                    <span class="role-badge-small">${reply.role}</span>
                    <span class="date">${new Date(reply.date).toLocaleString()}</span>
                </div>
                <p>${reply.text}</p>
            </div>
        `;
        list.appendChild(item);
    });
}

// Submit Reply
function submitReply() {
    const textarea = document.getElementById('reply-text');
    const text = textarea.value.trim();
    if (!text) return;

    const user = checkSession();
    if (!user) {
        if (typeof showModal === 'function') {
            showModal({
                title: 'Login Required',
                message: 'Please login to post a reply.',
                type: 'session',
                confirmText: 'Login',
                onConfirm: () => {
                    window.location.href = 'auth.html';
                }
            });
        } else {
            alert('Please login to reply.');
            window.location.href = 'auth.html';
        }
        return;
    }

    const urlParams = new URLSearchParams(window.location.search);
    const postId = urlParams.get('id');
    if (!postId) return;

    const posts = getPosts();
    const idx = posts.findIndex(p => p.id == postId);
    if (idx === -1) return;

    const reply = {
        author: user.name,
        role: user.role,
        date: new Date().toISOString(),
        text
    };

    posts[idx].replies.push(reply);
    savePosts(posts);

    textarea.value = '';
    renderComments(posts[idx].replies);

    if (typeof showToast === 'function') showToast('Reply posted!', 'success');
}

