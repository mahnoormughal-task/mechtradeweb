<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>New Discussion | MechTrade</title>
    <link rel="stylesheet" href="{{ asset('css/styles.css') }}">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>

<body>

    <!-- Navigation -->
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
    </header>

    <div class="auth-container"> <!-- Reuse centered layout -->
        <div class="auth-card" style="max-width: 700px;">
            <div class="auth-header"
                style="text-align: left; display: flex; justify-content: space-between; align-items: center;">
                <div>
                    <h2>Start Discussion</h2>
                    <p>Share your knowledge or ask for help</p>
                </div>
                <a href="{{ route('forum') }}" style="color: #666; font-size: 1.5rem;"><i class="fas fa-times"></i></a>
            </div>

            <form onsubmit="handleCreatePost(event)">
                <div class="form-group">
                    <label>Title</label>
                    <input type="text" id="post-title" placeholder="e.g., Best grade steel for marine applications?"
                        required>
                </div>

                <div class="form-group">
                    <label>Category</label>
                    <select id="post-category"
                        style="width: 100%; padding: 1rem; background: #0a0a0a; border: 1px solid #333; color: white; border-radius: 6px;">
                        <option value="Home Services">Home Services</option>
                        <option value="Industrial">Industrial Services</option>
                        <option value="Materials">Materials & Stock</option>
                        <option value="Advice">Engineers' Advice</option>
                    </select>
                </div>

                <div class="form-group">
                    <label>Content</label>
                    <textarea id="post-content" rows="8"
                        style="width: 100%; padding: 1rem; background: #0a0a0a; border: 1px solid #333; color: white; border-radius: 6px; resize: vertical;"
                        placeholder="Describe your topic in detail..." required></textarea>
                </div>

                <div class="form-actions" style="justify-content: flex-end; gap: 1rem;">
                    <a href="{{ route('forum') }}" class="btn-secondary" style="border: none;">Cancel</a>
                    <button type="submit" class="btn-primary">Post Discussion</button>
                </div>
            </form>
        </div>
    </div>

    <script src="{{ asset('js/script.js') }}"></script>
    <!-- <script src="{{ asset('js/auth.js') }}"></script> -->
    <script>
        window.laravelUser = {
            name: "{{ Auth::user()->name }}",
            email: "{{ Auth::user()->email }}",
            role: "{{ Auth::user()->account_type ?? 'User' }}"
        };
    </script>
    <script src="{{ asset('js/forum.js') }}"></script>
    <script>
        // Protect route
        // document.addEventListener('DOMContentLoaded', () => {
            // const user = checkSession();
            // if (!user) {
            //     alert('You must be logged in to create a post.');
            //     window.location.href = "{{ route('login') }}";
            // }
        // });
    </script>
</body>

</html>
