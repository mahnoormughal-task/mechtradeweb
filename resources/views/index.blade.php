<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MechTrade | Industrial Engineering Marketplace</title>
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
            <a href="{{ route('home') }}" class="active">Home</a>
            <a href="{{ route('marketplace') }}">Marketplace</a>
            <a href="{{ route('contracts') }}">Contracts</a>
            <a href="{{ route('forum') }}">Forum</a>
            <a href="{{ route('profile') }}">Profile</a>
        </nav>
        <a href="{{ route('register') }}" class="btn-primary">Join Portal</a>
    </header>

    <!-- Hero Section -->
    <section class="hero">
        <div class="hero-content">
            <div class="floating-label reveal active">Market Leader 2026</div>
            <h1 class="reveal active" style="transition-delay: 0.2s;">The Center of <br><span
                    style="color:var(--primary-color)">Industrial Power</span></h1>
            <p class="reveal active" style="transition-delay: 0.4s;">A high-performance ecosystem for engineering trade,
                <br>service contracts, and global industrial networking.
            </p>
            <div class="hero-buttons reveal active" style="transition-delay: 0.6s;">
                <a href="{{ route('marketplace') }}" class="btn-primary">Explore Market</a>
                <a href="{{ route('forum') }}" class="btn-secondary">Join Forum</a>
            </div>
        </div>
        <div class="scroll-indicator">
            <span>Explore</span>
            <div class="scroll-dot"></div>
        </div>
    </section>

    <!-- About Platform -->
    <section id="about" style="padding-top: 8rem;">
        <div class="section-title reveal">
            <div class="floating-label">Ecosystem</div>
            <h2>Industrial Synergy</h2>
        </div>
        <div class="grid-container">
            <div class="card section-glass reveal" style="transition-delay: 0.1s;">
                <i class="fas fa-search-dollar"></i>
                <h3>Global Market</h3>
                <p>Buy or sell anything from singular micro-components to heavy industrial fleet machinery. Secure,
                    verified, and direct.</p>
            </div>
            <div class="card section-glass reveal" style="transition-delay: 0.2s;">
                <i class="fas fa-users"></i>
                <h3>Engineering Forum</h3>
                <p>The neural network of MECHTRADE. Discuss projects, seek advice from experts, and network with global
                    contractors.</p>
            </div>
            <div class="card section-glass reveal" style="transition-delay: 0.3s;">
                <i class="fas fa-file-signature"></i>
                <h3>Service Contracts</h3>
                <p>Transparent bidding and official contracting. Hire specialized teams for fabrication, maintenance,
                    and installations.</p>
            </div>
        </div>
    </section>

    <!-- Products & Services -->
    <section id="services" class="trading-section" style="background: #0a0a0a;">
        <div class="section-title reveal">
            <div class="floating-label">Coverage</div>
            <h2>What We Trade</h2>
        </div>
        <div class="grid-container">
            <!-- Machinery Parts Feature -->
            <div class="card featured-card reveal" data-type="parts"
                style="background: url('{{ asset('images/machinery_parts_collage.png') }}');">
                <i class="fas fa-microchip"></i>
                <div class="featured-content">
                    <p>Core Components</p>
                    <h3>Machinery Parts</h3>
                </div>
            </div>

            <div class="card section-glass reveal" style="transition-delay: 0.2s;">
                <i class="fas fa-truck-monster"></i>
                <h3>Heavy Machinery</h3>
                <p>Lathe Machines, CNCs, Generators & Construction equipment available for direct purchase or lease.</p>
                <a href="{{ route('marketplace') }}"
                    style="color: var(--primary-color); font-weight: 700; text-decoration: none; display: block; margin-top: 1rem;">View
                    Inventory <i class="fas fa-arrow-right"></i></a>
            </div>

            <div class="card section-glass reveal" style="transition-delay: 0.3s;">
                <i class="fas fa-tools"></i>
                <h3>Expert Services</h3>
                <p>Specialized fabrication, predictive maintenance, and complex industrial repair works by verified
                    crews.</p>
                <a href="{{ route('contracts') }}"
                    style="color: var(--primary-color); font-weight: 700; text-decoration: none; display: block; margin-top: 1rem;">Browse
                    Contracts <i class="fas fa-arrow-right"></i></a>
            </div>

            <div class="card section-glass reveal" style="transition-delay: 0.4s;">
                <i class="fas fa-boxes"></i>
                <h3>Bulk Trading</h3>
                <p>Wholesale raw materials and components for large scale industries. High-volume procurement made
                    simple.</p>
                <a href="{{ route('marketplace') }}"
                    style="color: var(--primary-color); font-weight: 700; text-decoration: none; display: block; margin-top: 1rem;">Request
                    Bulk Quote <i class="fas fa-arrow-right"></i></a>
            </div>
        </div>
    </section>

    <!-- Statistics Section -->
    <section class="stats-section">
        <div class="stats-overlay" style="background: rgba(var(--primary-rgb), 0.05); backdrop-filter: blur(10px);">
        </div>
        <div class="stats-container reveal">
            <div class="stat-item">
                <h2 data-target="1500">0</h2>
                <p>Verified Entities</p>
            </div>
            <div class="stat-item">
                <h2 data-target="8500">0</h2>
                <p>Active Listings</p>
            </div>
            <div class="stat-item">
                <h2 data-target="450">0</h2>
                <p>Contracts Signed</p>
            </div>
            <div class="stat-item">
                <h2 data-target="98">0</h2>
                <p>Success Rate</p>
            </div>
        </div>
    </section>

    <!-- User Roles -->
    <section id="roles" style="background: #0f0f0f; padding: 6rem 0;">
        <div class="section-title reveal">
            <div class="floating-label">Get Started</div>
            <h2>Choose Your Sector</h2>
        </div>
        <div class="roles-container reveal">
            <div class="role-split role-buyer section-glass" style="margin: 0 1rem; border-radius: 20px;">
                <i class="fas fa-shopping-cart" style="font-size: 3rem; margin-bottom: 1.5rem; color: #fff;"></i>
                <h3>Procurement</h3>
                <p style="margin: 1rem 0; color: #aaa;">Sourcing parts and hiring contractors for industrial excellence.
                </p>
                <a href="{{ route('marketplace') }}" class="btn-primary">Find Suppliers</a>
            </div>
            <div class="role-split role-seller section-glass" style="margin: 0 1rem; border-radius: 20px;">
                <i class="fas fa-store"
                    style="font-size: 3rem; margin-bottom: 1.5rem; color: var(--primary-color);"></i>
                <h3>Supply Chain</h3>
                <p style="margin: 1rem 0; color: #aaa;">Liquidity for your stock and bidding opportunities for your
                    crews.</p>
                <a href="{{ route('marketplace.create') }}" class="btn-secondary">Start Selling</a>
            </div>
        </div>
    </section>

    <!-- Featured Listings & Market Insights -->
    <section id="market" class="trading-section premium-section-padding"
        style="background: #0d0d0d; position: relative; overflow: hidden;">
        <!-- Background Elements for Premium Feel -->
        <div
            style="position: absolute; top: -10%; right: -5%; width: 400px; height: 400px; background: radial-gradient(circle, rgba(255,107,0,0.05) 0%, transparent 70%); pointer-events: none;">
        </div>
        <div
            style="position: absolute; bottom: -10%; left: -5%; width: 400px; height: 400px; background: radial-gradient(circle, rgba(255,107,0,0.03) 0%, transparent 70%); pointer-events: none;">
        </div>

        <div class="section-header-enhanced reveal">
            <div class="title-block">
                <div class="floating-label">Marketplace</div>
                <h2>Premium Machinery</h2>
            </div>
            <a href="{{ route('marketplace') }}" class="btn-action-ghost">
                View All Inventory <i class="fas fa-arrow-right"></i>
            </a>
        </div>

        <div class="premium-grid">
            <!-- Card 1 -->
            <div class="premium-card reveal">
                <div class="card-image-wrap">
                    <img src="{{ asset('images/machinery_parts_collage.png') }}" alt="Hydraulic CNC" class="card-image">
                    <div class="card-tag">Heavy Industry</div>
                </div>
                <div class="card-body">
                    <h3 class="card-title">Hydraulic CNC Press Brake - 2026 Model</h3>
                    <div class="card-info-row">
                        <div class="card-location">
                            <i class="fas fa-map-marker-alt"></i> New York, USA
                        </div>
                        <div class="card-price">$24,900</div>
                    </div>
                </div>
            </div>

            <!-- Card 2 -->
            <div class="premium-card reveal" style="transition-delay: 0.1s;">
                <div class="card-image-wrap">
                    <div class="card-image"
                        style="background: #1a1a1a; display: flex; align-items: center; justify-content: center;">
                        <i class="fas fa-cogs fa-4x" style="color: #333;"></i>
                    </div>
                    <div class="card-tag">Parts & Spares</div>
                </div>
                <div class="card-body">
                    <h3 class="card-title">Industrial Steel Gear Set - High Torque</h3>
                    <div class="card-info-row">
                        <div class="card-location">
                            <i class="fas fa-box"></i> 500 Units Avail.
                        </div>
                        <div class="card-price">$450/set</div>
                    </div>
                </div>
            </div>

            <!-- Card 3 -->
            <div class="premium-card reveal" style="transition-delay: 0.2s;">
                <div class="card-image-wrap">
                    <div class="card-image"
                        style="background: #1a1a1a; display: flex; align-items: center; justify-content: center;">
                        <i class="fas fa-industry fa-4x" style="color: #333;"></i>
                    </div>
                    <div class="card-tag">Plant Equipment</div>
                </div>
                <div class="card-body">
                    <h3 class="card-title">Diesel Generator 500kVA Ultra-Quiet</h3>
                    <div class="card-info-row">
                        <div class="card-location">
                            <i class="fas fa-clock"></i> 2019 Model
                        </div>
                        <div class="card-price">$18,500</div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Testimonials -->
    <section class="testimonials-section reveal" style="padding: 6rem 0; background: #0a0a0a;">
        <div class="section-title">
            <div class="floating-label">Partners</div>
            <h2>Industrial Trust</h2>
        </div>
        <div class="grid-container">
            <div class="testimonial-card section-glass" style="border-left: 4px solid var(--primary-color);">
                <i class="fas fa-quote-left quote-icon" style="color: rgba(255,107,0,0.2);"></i>
                <p style="font-style: italic; color: #ccc;">"MechTrade revolutionized how we procure raw materials. The
                    contract system is seamless and secure."</p>
                <div class="client-info" style="margin-top: 2rem;">
                    <div class="client-avatar" style="border: 2px solid var(--primary-color);"></div>
                    <div>
                        <h4 style="color: white; margin: 0;">John Doe</h4>
                        <span style="color: #666; font-size: 0.8rem;">Procurement Head, BuildSteel Inc.</span>
                    </div>
                </div>
            </div>
            <div class="testimonial-card section-glass" style="border-left: 4px solid #fff;">
                <i class="fas fa-quote-left quote-icon" style="color: rgba(255,255,255,0.1);"></i>
                <p style="font-style: italic; color: #ccc;">"Selling our surplus heavy machinery was never this easy. We
                    found a verified buyer within 48 hours."</p>
                <div class="client-info" style="margin-top: 2rem;">
                    <div class="client-avatar" style="border: 2px solid #fff;"></div>
                    <div>
                        <h4 style="color: white; margin: 0;">Sarah Smith</h4>
                        <span style="color: #666; font-size: 0.8rem;">Manager, Factory Solutions</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- FAQ -->
    <section id="faq">
        <div class="section-title hidden">
            <p>Support</p>
            <h2>Common Questions</h2>
        </div>
        <div class="faq-container hidden">
            <div class="faq-item">
                <button class="faq-question">
                    How does the verification process work?
                    <i class="fas fa-chevron-down"></i>
                </button>
                <div class="faq-answer">
                    <p>We strictly verify all corporate accounts through government business registration documents and
                        physical address verification to ensure a safe trading environment.</p>
                </div>
            </div>
            <div class="faq-item">
                <button class="faq-question">
                    Is there a commission fee?
                    <i class="fas fa-chevron-down"></i>
                </button>
                <div class="faq-answer">
                    <p>We charge a small 2% transaction fee on successful sales through the marketplace. Posting ads in
                        the forum is free for basic members.</p>
                </div>
            </div>
            <div class="faq-item">
                <button class="faq-question">
                    Can I lease equipment instead of buying?
                    <i class="fas fa-chevron-down"></i>
                </button>
                <div class="faq-answer">
                    <p>Yes, many sellers offer leasing options. Look for the 'Lease Available' tag on machinery listings
                        or filter your search accordingly.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Newsletter -->
    <section class="newsletter-section" style="border: none;">
        <div class="newsletter-box section-glass reveal">
            <div class="floating-label">Stay Ahead</div>
            <h2>Industrial Briefings</h2>
            <p style="color: #888; margin-bottom: 2rem;">Get market trends, price fluctuations, and active tender alerts
                direct to your terminal.</p>
            <div class="input-group" style="background: rgba(0,0,0,0.3); padding: 5px; border-radius: 8px;">
                <input type="email" placeholder="work-email@company.com"
                    style="background: transparent; border: none; padding: 1rem;">
                <button class="btn-primary">Secure Channel</button>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer style="background: #050505; border-top: 1px solid rgba(255,255,255,0.05);">
        <div class="footer-content">
            <div class="footer-col">
                <div class="logo">MECH<span style="color:white;">TRADE</span></div>
                <p style="margin-top: 1.5rem; color: #888; font-size: 0.9rem;">The unified digital terminal for
                    industrial operations and engineering commerce.</p>
            </div>
            <div class="footer-col">
                <h4>Nodes</h4>
                <ul>
                    <li><a href="{{ route('marketplace') }}">Marketplace</a></li>
                    <li><a href="{{ route('forum') }}">Forum</a></li>
                    <li><a href="{{ route('contracts') }}">Contracts</a></li>
                    <li><a href="#">Network Registry</a></li>
                </ul>
            </div>
            <div class="footer-col">
                <h4>Support</h4>
                <ul>
                    <li><a href="#">Industrial Safety</a></li>
                    <li><a href="#">Technical Support</a></li>
                    <li><a href="#">Trade Policies</a></li>
                    <li><a href="#">Compliance</a></li>
                </ul>
            </div>
            <div class="footer-col">
                <h4>HQ</h4>
                <ul>
                    <li><a href="#">terminal@mechtrade.com</a></li>
                    <li><a href="#"><i class="fas fa-map-marker-alt"></i> Industrial Zone A1, Tech City</a></li>
                    <li><a href="#"><i class="fas fa-phone"></i> +1 800 INDUSTRIAL</a></li>
                </ul>
            </div>
        </div>
        <div class="copyright" style="border-color: rgba(255,255,255,0.03);">
            <p style="color: #444;">&copy; 2026 MECHTRADE OPERATIONAL TERMINAL. SYSTEM STATUS: <span
                    style="color: #00ff88;">OPTIMAL</span></p>
        </div>
    </footer>

    <script src="{{ asset('js/script.js') }}"></script>
</body>

</html>