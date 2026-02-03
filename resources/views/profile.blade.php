<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $user->name }} | Profile | MechTrade</title>
    <link rel="stylesheet" href="{{ asset('css/styles.css') }}">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        .profile-header-banner {
            height: 250px;
            background:
                {{ $user->cover_photo ? 'url(' . asset('storage/' . $user->cover_photo) . ')' : 'linear-gradient(135deg, #1e1e2d 0%, #2a2a3e 100%)' }}
            ;
            background-size: cover;
            background-position: center;
            border-radius: 15px;
            margin-bottom: -60px;
            position: relative;
            border: 1px solid #333;
        }

        .user-card-profile {
            background: var(--card-bg);
            border: 1px solid #2a2a3e;
            padding: 1.5rem;
            border-radius: 12px;
            position: relative;
            z-index: 2;
        }

        .social-links-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(120px, 1fr));
            gap: 10px;
            margin-top: 1.5rem;
        }

        .social-link-item {
            display: flex;
            align-items: center;
            gap: 8px;
            background: #1a1a2e;
            padding: 8px 12px;
            border-radius: 8px;
            text-decoration: none;
            color: #eee;
            font-size: 0.85rem;
            border: 1px solid #333;
            transition: 0.3s;
        }

        .social-link-item:hover {
            border-color: var(--primary-color);
            background: #252545;
        }

        .info-detail-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 12px;
            font-size: 0.9rem;
            border-bottom: 1px solid #222;
            padding-bottom: 8px;
        }

        .info-detail-label {
            color: #888;
        }

        .info-detail-value {
            color: #fff;
            font-weight: 600;
        }
    </style>
</head>

<body>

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
            <a href="{{ route('forum') }}">Forum</a>
            <a href="{{ route('profile') }}" class="active">Profile</a>
        </nav>
        <button onclick="event.preventDefault(); document.getElementById('logout-form').submit();"
            class="btn-primary">Sign Out</button>
        <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none" style="display: none;">
            @csrf
        </form>
    </header>

    <div class="profile-container"
        style="max-width: 1200px; margin: 80px auto; padding: 0 1rem; display: grid; grid-template-columns: 320px 1fr; gap: 2rem;">

        <!-- Sidebar -->
        <aside class="profile-sidebar">
            <div class="user-card-profile">
                <div class="profile-avatar"
                    style="width: 120px; height: 120px; border-radius: 50%; background: #252525; display: flex; align-items: center; justify-content: center; margin: 0 auto 1rem auto; border: 4px solid var(--card-bg); position: relative; {{ $user->profile_picture ? 'background-image: url(' . asset('storage/' . $user->profile_picture) . '); background-size: cover; background-position: center;' : '' }}">
                    @if(!$user->profile_picture)
                        <i class="fas fa-user" style="font-size: 3rem; color: #444;"></i>
                    @endif
                </div>
                <div style="text-align: center;">
                    <h3 style="color: white; font-size: 1.5rem; margin-bottom: 0.2rem;">{{ $user->name }}</h3>
                    <p style="color: var(--primary-color); font-weight: 600; font-size: 0.9rem; margin-bottom: 0.5rem;">
                        &#64;{{ $user->username ?? 'user' . $user->id }}</p>
                    <span class="role-badge">{{ ucfirst($user->account_type ?? 'User') }}</span>
                </div>

                <div style="margin-top: 1.5rem; padding-top: 1.5rem; border-top: 1px solid #333;">
                    <p
                        style="color: #bbb; font-size: 0.9rem; line-height: 1.6; font-style: italic; text-align: center;">
                        "{{ $user->bio ?? 'No bio yet.' }}"
                    </p>
                </div>

                <div class="social-links-grid">
                    @if($user->twitter_url)
                        <a href="{{ $user->twitter_url }}" target="_blank" class="social-link-item"><i
                                class="fab fa-twitter" style="color:#1DA1F2;"></i> Twitter</a>
                    @endif
                    @if($user->linkedin_url)
                        <a href="{{ $user->linkedin_url }}" target="_blank" class="social-link-item"><i
                                class="fab fa-linkedin" style="color:#0A66C2;"></i> LinkedIn</a>
                    @endif
                    @if($user->website_url)
                        <a href="{{ $user->website_url }}" target="_blank" class="social-link-item"><i
                                class="fas fa-globe"></i> Website</a>
                    @endif
                    @if($user->portfolio_url)
                        <a href="{{ $user->portfolio_url }}" target="_blank" class="social-link-item"><i
                                class="fas fa-briefcase"></i> Portfolio</a>
                    @endif
                </div>

                <a href="{{ route('profile.edit') }}" class="btn-primary w-100"
                    style="margin-top:1.5rem; text-align:center; display:block; padding: 0.8rem; text-decoration: none; border-radius: 8px;">Edit
                    My Profile</a>
            </div>

            <div class="user-card-profile" style="margin-top: 1.5rem;">
                <h4 style="color: var(--primary-color); margin-bottom: 1rem; font-size: 1rem;"><i
                        class="fas fa-info-circle"></i> Info</h4>
                <div class="info-detail-row">
                    <span class="info-detail-label">Joined</span>
                    <span class="info-detail-value">{{ $user->created_at->format('M Y') }}</span>
                </div>
                @if($user->dob)
                    <div class="info-detail-row">
                        <span class="info-detail-label">Birthday</span>
                        <span class="info-detail-value">{{ $user->dob->format('M d') }}</span>
                    </div>
                @endif
                @if($user->gender)
                    <div class="info-detail-row">
                        <span class="info-detail-label">Gender</span>
                        <span class="info-detail-value">{{ $user->gender }}</span>
                    </div>
                @endif
                @if($user->pronouns)
                    <div class="info-detail-row">
                        <span class="info-detail-label">Pronouns</span>
                        <span class="info-detail-value">{{ $user->pronouns }}</span>
                    </div>
                @endif
            </div>
        </aside>

        <!-- Main Content -->
        <main class="profile-content">
            <div class="profile-tabs">
                <button class="profile-tab active" onclick="switchProfileTab('activity')">Activity</button>
                <button class="profile-tab" onclick="switchProfileTab('contracts')">Contracts</button>
                <button class="profile-tab" onclick="switchProfileTab('bids')">My Bids</button>
                <button class="profile-tab" onclick="switchProfileTab('marketplace')">Marketplace</button>
            </div>

            <!-- TAB 1: ACTIVITY TIMELINE -->
            <div id="tab-activity" class="profile-section active">
                <div class="activity-header-meta">
                    <h2 class="section-heading">Recent Activity</h2>
                    <div class="activity-filters">
                        <button class="activity-filter-btn active" onclick="filterActivity('all')">All</button>
                        <button class="activity-filter-btn" onclick="filterActivity('contract')">Contracts</button>
                        <button class="activity-filter-btn" onclick="filterActivity('bid')">Bids</button>
                        <button class="activity-filter-btn" onclick="filterActivity('market')">Market</button>
                    </div>
                </div>

                <div class="activity-stream">
                    @forelse($activities as $activity)
                        <div class="activity-card" data-type="{{ $activity['type'] }}">
                            <div class="activity-type-icon">
                                <i class="{{ $activity['icon'] }}"></i>
                            </div>
                            <div class="activity-info">
                                <div class="activity-title-row">
                                    <h4>{{ $activity['title'] }}</h4>
                                    <span class="activity-date">{{ $activity['date']->diffForHumans() }}</span>
                                </div>
                                <p class="activity-desc">{!! $activity['description'] !!}</p>
                                <div class="activity-footer">
                                    <div class="activity-tags">
                                        @if($activity['amount'])
                                            <span class="activity-tag">${{ number_format($activity['amount'], 2) }}</span>
                                        @endif
                                        <span class="activity-tag">{{ ucfirst($activity['type']) }}</span>
                                    </div>
                                    <div class="activity-actions">
                                        @if($activity['link'])
                                            <a href="{{ $activity['link'] }}" class="btn-action-ghost"
                                                style="text-decoration:none;">View Details</a>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="activity-card">
                            <div class="activity-info">
                                <p>No recent activity found.</p>
                            </div>
                        </div>
                    @endforelse
                </div>
            </div>

            <!-- TAB 2: CONTRACTS -->
            <div id="tab-contracts" class="profile-section">
                <div class="section-header-flex">
                    <h2 class="section-heading">Contracts</h2>
                    <a href="{{ route('contracts.create') }}" class="btn-primary small" style="text-decoration:none;"><i
                            class="fas fa-plus"></i> New</a>
                </div>
                <div class="history-block">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Title</th>
                                <th>Date</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($contracts as $contract)
                                <tr>
                                    <td>#{{ $contract->id }}</td>
                                    <td>{{ $contract->title }}</td>
                                    <td>{{ $contract->created_at->format('M d, Y') }}</td>
                                    <td><span
                                            class="status-badge {{ $contract->status }}">{{ ucfirst($contract->status) }}</span>
                                    </td>
                                    <td><a href="{{ route('contracts.show', $contract->id) }}" class="action-btn-small"
                                            title="View"><i class="fas fa-eye"></i></a></td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" style="text-align:center;">No contracts found.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- TAB 3: BIDS -->
            <div id="tab-bids" class="profile-section">
                <h2 class="section-heading">My Bids</h2>
                <div class="history-block">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>Listing</th>
                                <th>Amount</th>
                                <th>Status</th>
                                <th>Date</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($bids as $bid)
                                <tr>
                                    <td>{{ $bid->listing->title ?? 'N/A' }}</td>
                                    <td>${{ number_format($bid->amount, 2) }}</td>
                                    <td><span class="status-badge {{ $bid->status }}">{{ ucfirst($bid->status) }}</span>
                                    </td>
                                    <td>{{ $bid->created_at->format('M d, Y') }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" style="text-align:center;">No bids found.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- TAB 4: MARKETPLACE -->
            <div id="tab-marketplace" class="profile-section">
                <div class="section-header-flex">
                    <h2 class="section-heading">My Listings</h2>
                    <a href="{{ route('marketplace.create') }}" class="btn-primary small"
                        style="text-decoration:none;"><i class="fas fa-plus"></i> Sell</a>
                </div>
                <div class="history-block">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>Item</th>
                                <th>Price</th>
                                <th>Status</th>
                                <th>Date</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($listings as $listing)
                                <tr>
                                    <td>{{ $listing->title }}</td>
                                    <td>${{ number_format($listing->price, 2) }}</td>
                                    <td><span
                                            class="status-badge {{ $listing->status }}">{{ ucfirst($listing->status) }}</span>
                                    </td>
                                    <td>{{ $listing->created_at->format('M d, Y') }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" style="text-align:center;">No listings found.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </main>
    </div>


    <script src="{{ asset('js/script.js') }}"></script>
    <script>
        function switchProfileTab(tabName) {
            document.querySelectorAll('.profile-section').forEach(el => el.classList.remove('active'));
            document.querySelectorAll('.profile-tab').forEach(el => el.classList.remove('active'));
            document.getElementById('tab-' + tabName).classList.add('active');
            event.target.classList.add('active');
        }

        function filterActivity(type) {
            document.querySelectorAll('.activity-filter-btn').forEach(btn => btn.classList.remove('active'));
            event.target.classList.add('active');

            document.querySelectorAll('.activity-card').forEach(card => {
                if (type === 'all' || card.getAttribute('data-type') === type) {
                    card.style.display = 'flex';
                } else {
                    card.style.display = 'none';
                }
            });
        }
    </script>
</body>

</html>