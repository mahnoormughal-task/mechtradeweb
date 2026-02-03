<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Post Details | MechTrade</title>
    <link rel="stylesheet" href="{{ asset('css/styles.css') }}">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>

<body>

    <header>
        <div class="logo">MECH<span style="color:white;">TRADE</span> <span
                style="font-size: 0.8rem; color: #666; margin-left:10px;">FORUM</span></div>
        <nav class="nav-links">
            <a href="{{ route('forum') }}"> <i class="fas fa-arrow-left"></i> Back to Forum</a>
        </nav>
    </header>

    <div class="forum-container" style="max-width: 900px; margin: 0 auto; padding-top: 2rem;">

        <div id="post-detail-container">
            <!-- Content loaded via JS -->
            <div class="placeholder-loading">Loading post...</div>
        </div>

        <div class="comments-section" style="margin-top: 3rem;">
            <h3><i class="fas fa-comments"></i> Discussion</h3>

            <div id="comments-list">
                <!-- Comments loaded via JS -->
            </div>

            <!-- Reply Box -->
            @auth
            <div class="reply-box" id="reply-box">
                <textarea id="reply-text" placeholder="Write a professional reply..." rows="4"></textarea>
                <button onclick="submitReply()" class="btn-primary">Post Reply</button>
            </div>
            @else
            <div id="login-to-reply"
                style="text-align: center; margin-top: 2rem; padding: 2rem; background: #1a1a1a; border-radius: 8px;">
                <p>Please <a href="{{ route('login') }}" style="color: var(--primary-color);">login</a> to join the discussion.</p>
            </div>
            @endauth
        </div>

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
        document.addEventListener('DOMContentLoaded', () => {
            const urlParams = new URLSearchParams(window.location.search);
            const postId = urlParams.get('id');
            if (postId) {
                loadPostDetails(postId);
            } else {
                window.location.href = "{{ route('forum') }}";
            }

            // const user = checkSession();
            // if (user) {
            //     document.getElementById('reply-box').classList.remove('hidden');
            //     document.getElementById('login-to-reply').style.display = 'none';
            // }
        });
    </script>
</body>

</html>
