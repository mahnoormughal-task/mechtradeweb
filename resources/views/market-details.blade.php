<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $listing->title }} | MechTrade Marketplace</title>
    <link rel="stylesheet" href="{{ asset('css/styles.css') }}">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        /* Page Specific Styles for Professional Layout */
        body {
            background-color: #0f0f0f;
            color: #e0e0e0;
        }

        .main-wrapper {
            max-width: 1200px;
            margin: 0 auto;
            padding: 100px 20px 40px;
        }

        .breadcrumb {
            margin-bottom: 2rem;
            color: #888;
            font-size: 0.9rem;
        }

        .breadcrumb a {
            color: #888;
            text-decoration: none;
            transition: 0.2s;
        }

        .breadcrumb a:hover {
            color: var(--primary-color);
        }

        .content-grid {
            display: grid;
            grid-template-columns: 1fr 400px;
            gap: 2rem;
        }

        @media (max-width: 900px) {
            .content-grid {
                grid-template-columns: 1fr;
            }
        }

        /* Image Gallery/Preview */
        .image-showcase {
            background: #1a1a1a;
            border-radius: 12px;
            border: 1px solid #2a2a2a;
            padding: 1rem;
            margin-bottom: 2rem;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 400px; /* Fixed height for consistency */
            overflow: hidden;
        }

        .image-showcase img {
            max-width: 100%;
            max-height: 100%;
            object-fit: contain;
            border-radius: 8px;
        }

        /* Details Card */
        .details-card {
            background: #1a1a1a;
            border-radius: 12px;
            border: 1px solid #2a2a2a;
            padding: 2rem;
            margin-bottom: 2rem;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.2);
        }

        .product-title {
            font-size: 2rem;
            font-weight: 700;
            color: white;
            margin-bottom: 0.5rem;
            line-height: 1.2;
        }

        .product-meta {
            display: flex;
            gap: 1.5rem;
            color: #888;
            font-size: 0.9rem;
            align-items: center;
            margin-bottom: 1.5rem;
        }

        .section-heading {
            font-size: 1.2rem;
            color: white;
            margin-bottom: 1rem;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 0.8rem;
        }

        .section-heading i {
            color: var(--primary-color);
        }

        .description-text {
            line-height: 1.8;
            color: #ccc;
            font-size: 1rem;
            margin-bottom: 1.5rem;
            white-space: pre-line;
        }

        /* Sidebar Styles */
        .sidebar-card {
            background: #1a1a1a;
            border-radius: 12px;
            border: 1px solid #2a2a2a;
            padding: 1.5rem;
            margin-bottom: 1.5rem;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.2);
        }

        .price-tag {
            font-size: 2.5rem;
            font-weight: 700;
            color: var(--primary-color);
            margin-bottom: 0.5rem;
        }

        .price-label {
            font-size: 0.9rem;
            color: #888;
            margin-bottom: 1.5rem;
        }

        .action-btn {
            width: 100%;
            padding: 1rem;
            border-radius: 6px;
            font-weight: 600;
            text-align: center;
            margin-bottom: 1rem;
            cursor: pointer;
            transition: 0.2s;
            border: none;
            font-size: 1rem;
            display: block;
            text-decoration: none;
        }

        .btn-buy {
            background: white;
            color: black;
        }

        .btn-buy:hover {
            background: #e0e0e0;
        }

        .btn-contact {
            background: transparent;
            border: 1px solid #444;
            color: white;
        }

        .btn-contact:hover {
            border-color: var(--primary-color);
            color: var(--primary-color);
        }

        .spec-list {
            list-style: none;
            margin-top: 1rem;
        }

        .spec-list li {
            display: flex;
            justify-content: space-between;
            margin-bottom: 0.8rem;
            font-size: 0.95rem;
            padding-bottom: 0.8rem;
            border-bottom: 1px solid #2a2a2a;
        }

        .spec-list li:last-child {
            border-bottom: none;
        }

        .spec-label {
            color: #888;
        }

        .spec-value {
            color: white;
            font-weight: 500;
        }

        .seller-profile {
            display: flex;
            align-items: center;
            gap: 1rem;
            margin-bottom: 1rem;
        }

        .seller-avatar {
            width: 48px;
            height: 48px;
            background: #252525;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #666;
            font-size: 1.2rem;
        }

        .badge-condition {
            padding: 0.25rem 0.75rem;
            border-radius: 50px;
            font-size: 0.75rem;
            font-weight: 600;
            text-transform: uppercase;
            background: #333;
            color: white;
            border: 1px solid #444;
        }
    </style>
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
            <a href="{{ route('marketplace') }}" class="active">Marketplace</a>
            <a href="{{ route('contracts') }}">Contracts</a>
            <a href="{{ route('forum') }}">Forum</a>
            <a href="{{ route('profile') }}">Profile</a>
        </nav>
        <div class="header-actions">
            <a href="{{ route('marketplace.create') }}" class="btn-primary small">Sell Item</a>
        </div>
    </header>

    <div class="main-wrapper">
        <!-- Breadcrumb -->
        <div class="breadcrumb">
            <a href="{{ route('home') }}">Home</a> &nbsp;/&nbsp;
            <a href="{{ route('marketplace') }}">Marketplace</a> &nbsp;/&nbsp;
            <span style="color: #ccc;">{{ \Illuminate\Support\Str::limit($listing->title, 30) }}</span>
        </div>

        <div class="content-grid">
            <!-- Left Column: Main Content -->
            <div class="main-content">
                
                <!-- Image Showcase -->
                <div class="image-showcase">
                    @if($listing->image_path)
                        <img src="{{ asset('storage/' . $listing->image_path) }}" alt="{{ $listing->title }}">
                    @else
                        <div style="text-align: center; color: #555;">
                            <i class="fas fa-image" style="font-size: 4rem; margin-bottom: 1rem;"></i>
                            <p>No Image Available</p>
                        </div>
                    @endif
                </div>

                <div class="details-card">
                    <div class="product-meta">
                        <span class="badge-condition">{{ $listing->condition }}</span>
                        <span><i class="fas fa-folder"></i> {{ $listing->category }}</span>
                        <span><i class="far fa-clock"></i> Posted {{ $listing->created_at->diffForHumans() }}</span>
                    </div>

                    <h1 class="product-title">{{ $listing->title }}</h1>
                    
                    <div style="margin-top: 2rem;">
                        <h3 class="section-heading"><i class="fas fa-align-left"></i> Description</h3>
                        <div class="description-text">
                            {!! nl2br(e($listing->description)) !!}
                        </div>
                    </div>

                    @if($listing->location)
                    <div style="margin-top: 2rem;">
                        <h3 class="section-heading"><i class="fas fa-map-marker-alt"></i> Item Location</h3>
                        <p style="color: #ccc;">{{ $listing->location }}</p>
                    </div>
                    @endif
                </div>
            </div>

            <!-- Right Column: Sidebar -->
            <aside class="sidebar-wrapper">
                <!-- Price & Action Card -->
                <div class="sidebar-card">
                    <div class="price-tag">${{ number_format($listing->price, 2) }}</div>
                    <div class="price-label">Asking Price</div>
                    
                    <button class="action-btn btn-buy">Make an Offer</button>
                    <button class="action-btn btn-contact">Contact Seller</button>

                    <ul class="spec-list">
                        <li>
                            <span class="spec-label">Condition</span>
                            <span class="spec-value">{{ $listing->condition }}</span>
                        </li>
                        <li>
                            <span class="spec-label">Brand</span>
                            <span class="spec-value">{{ $listing->brand ?? 'N/A' }}</span>
                        </li>
                        <li>
                            <span class="spec-label">Category</span>
                            <span class="spec-value">{{ $listing->category }}</span>
                        </li>
                        <li>
                            <span class="spec-label">Listing ID</span>
                            <span class="spec-value">#{{ $listing->id }}</span>
                        </li>
                    </ul>
                </div>

                <!-- Seller Info Card -->
                <div class="sidebar-card">
                    <h3 class="section-heading" style="font-size: 1rem; margin-bottom: 1.5rem;">Sold By</h3>
                    <div class="seller-profile">
                        <div class="seller-avatar">
                            <i class="fas fa-user"></i>
                        </div>
                        <div>
                            <h4 style="color: white; margin-bottom: 0.2rem;">{{ $listing->user->name ?? 'Unknown User' }}</h4>
                            <div style="font-size: 0.8rem; color: #888;">Member since {{ $listing->user->created_at->format('Y') }}</div>
                        </div>
                    </div>
                    
                    <div style="font-size: 0.9rem; color: #888; margin-top: 1rem;">
                        <div style="margin-bottom: 0.5rem;">
                            <i class="fas fa-envelope" style="width: 20px; text-align: center;"></i> {{ $listing->user->email ?? 'Hidden' }}
                        </div>
                    </div>
                </div>
            </aside>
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
                </ul>
            </div>
            <div class="footer-col">
                <h4>Support</h4>
                <ul>
                    <li><a href="#">Help Center</a></li>
                    <li><a href="#">Terms & Conditions</a></li>
                </ul>
            </div>
            <div class="footer-col">
                <h4>Contact</h4>
                <ul>
                    <li><a href="#">info@mechtrade.com</a></li>
                </ul>
            </div>
        </div>
        <div class="copyright">
            <p>&copy; 2026 MechTrade. All Rights Reserved.</p>
        </div>
    </footer>

    <script src="{{ asset('js/script.js') }}"></script>
</body>

</html>