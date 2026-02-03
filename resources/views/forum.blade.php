<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Forum | MechTrade</title>
    <link rel="stylesheet" href="{{ asset('css/styles.css') }}">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>

<body>

    <!-- Header -->
    <header>
        <a href="{{ route('home') }}" style="text-decoration:none;">
            <div class="logo">MECH<span style="color:white;">TRADE</span></div>
        </a>
        <div class="mobile-toggle">
            <i class="fas fa-bars"></i>
        </div>
        <nav class="nav-links">
            <a href="{{ route('home') }}">Home</a>
            <a href="{{ route('marketplace') }}">Marketplace</a>
            <a href="{{ route('contracts') }}">Contracts</a>
            <a href="{{ route('forum') }}" class="active">Forum</a>
            <a href="{{ route('profile') }}">Profile</a>
        </nav>
        <div id="auth-buttons">
            <a href="{{ route('login') }}" class="btn-primary">Join Portal</a>
        </div>
    </header>

    <div class="forum-container">
        <!-- Sidebar -->
        <aside class="forum-sidebar">
            <a href="{{ route('forum.create') }}" class="btn-primary w-100" style="text-align: center; margin-bottom: 2rem;">
                <i class="fas fa-plus"></i> Start Discussion
            </a>

            <div class="filter-group">
                <h4>Categories</h4>
                <ul class="filter-list" id="category-list">
                    <li onclick="filterPosts('All')" class="active"><i class="fas fa-globe"></i> All Topics</li>
                    <li onclick="filterPosts('Home Services')"><i class="fas fa-home"></i> Home Services</li>
                    <li onclick="filterPosts('Industrial')"><i class="fas fa-industry"></i> Industrial Services</li>
                    <li onclick="filterPosts('Materials')"><i class="fas fa-cubes"></i> Materials & Stock</li>
                    <li onclick="filterPosts('Advice')"><i class="fas fa-hard-hat"></i> Engineers' Advice</li>
                </ul>
            </div>
        </aside>

        <!-- Main Content -->
        <main class="forum-content">
            <!-- Search & Filter Bar -->
            <div class="market-header">
                <div class="search-bar">
                    <i class="fas fa-search"></i>
                    <input type="text" id="forum-search" placeholder="Search discussions..." onkeyup="searchPosts()">
                </div>
                <div class="sort-options">
                    <select id="sort-posts" onchange="sortPosts()">
                        <option value="newest">Newest First</option>
                        <option value="popular">Most Popular</option>
                    </select>
                </div>
            </div>

            <!-- Posts Feed -->
            <div id="posts-feed" class="posts-feed">
                <!-- Posts will be injected here via JS -->
                <div class="placeholder-loading">Loading discussions...</div>
            </div>
        </main>
    </div>

    <!-- Footer -->
    <footer>
        <div class="footer-content">
            <div class="footer-col">
                <div class="logo">MECH<span style="color:white;">TRADE</span></div>
                <p style="margin-top: 1rem;">Connecting the industrial world.</p>
            </div>
            <div class="footer-col">
                <h4>Platform</h4>
                <ul>
                    <li><a href="{{ route('marketplace') }}">Marketplace</a></li>
                    <li><a href="{{ route('forum') }}">Forum</a></li>
                    <li><a href="{{ route('contracts') }}">Contracts</a></li>
                    <li><a href="#">Pricing</a></li>
                </ul>
            </div>
            <div class="footer-col">
                <h4>Support</h4>
                <ul>
                    <li><a href="#">Help Center</a></li>
                    <li><a href="#">Safety</a></li>
                    <li><a href="#">Terms & Conditions</a></li>
                </ul>
            </div>
            <div class="footer-col">
                <h4>Contact</h4>
                <ul>
                    <li><a href="#">info@mechtrade.com</a></li>
                    <li><a href="#">+1 234 567 890</a></li>
                </ul>
            </div>
        </div>
        <div class="copyright">
            <p>&copy; 2026 MechTrade. All Rights Reserved.</p>
        </div>
    </footer>

    <!-- Scripts -->
    <!-- <script src="{{ asset('js/auth.js') }}"></script> -->
    <script>
        window.laravelUser = {
            name: "{{ Auth::user()->name }}",
            email: "{{ Auth::user()->email }}",
            role: "{{ Auth::user()->account_type ?? 'User' }}"
        };
    </script>
    <script src="{{ asset('js/forum.js') }}"></script>
    <script src="{{ asset('js/script.js') }}"></script>
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            loadPosts();
            // updateAuthButton();
        });

        function updateAuthButton() {
            // const user = checkSession();
            // const authContainer = document.getElementById('auth-buttons');
            // if (user) {
            //     authContainer.innerHTML = `
            //         <a href="{{ route('dashboard') }}" class="btn-secondary" style="border:none; color:white;">
            //             <i class="fas fa-user-circle"></i> ${user.name.split(' ')[0]}
            //         </a>
            //     `;
            // }
        }
    </script>
</body>

</html>
