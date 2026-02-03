<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $contract->title }} | MechTrade Contracts</title>
    <link rel="stylesheet" href="{{ asset('css/styles.css') }}">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        /* Page Specific Styles for Professional Layout */
        body {
            background-color: #0f0f0f; /* var(--dark-bg) */
            color: #e0e0e0; /* var(--text-color) */
        }

        .main-wrapper {
            max-width: 1200px;
            margin: 0 auto;
            padding: 100px 20px 40px; /* Top padding for fixed header */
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
            grid-template-columns: 1fr 360px;
            gap: 2rem;
        }

        @media (max-width: 900px) {
            .content-grid {
                grid-template-columns: 1fr;
            }
        }

        /* Card Styles */
        .details-card {
            background: #1a1a1a; /* var(--card-bg) */
            border-radius: 12px;
            border: 1px solid #2a2a2a;
            padding: 2rem;
            margin-bottom: 2rem;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.2);
        }

        .details-header {
            border-bottom: 1px solid #2a2a2a;
            padding-bottom: 1.5rem;
            margin-bottom: 1.5rem;
        }

        .contract-title {
            font-size: 2rem;
            font-weight: 700;
            color: white;
            margin-bottom: 0.5rem;
            line-height: 1.2;
        }

        .meta-info {
            display: flex;
            gap: 1.5rem;
            color: #888;
            font-size: 0.9rem;
            align-items: center;
            flex-wrap: wrap;
        }

        .meta-item {
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .status-badge {
            padding: 0.25rem 0.75rem;
            border-radius: 50px;
            font-size: 0.75rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .status-open {
            background: rgba(46, 204, 113, 0.15);
            color: #2ecc71;
            border: 1px solid rgba(46, 204, 113, 0.3);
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
            white-space: pre-line; /* Preserves newlines but handles wrapping */
        }

        .attachment-box {
            background: #111;
            border: 1px solid #333;
            border-radius: 8px;
            padding: 1rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-top: 1rem;
            transition: 0.2s;
        }

        .attachment-box:hover {
            border-color: var(--primary-color);
            background: #161616;
        }

        .file-info {
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .file-icon {
            font-size: 1.5rem;
            color: var(--primary-color);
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

        .budget-label {
            font-size: 0.9rem;
            color: #888;
            margin-bottom: 0.5rem;
        }

        .budget-amount {
            font-size: 2.2rem;
            font-weight: 700;
            color: white;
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
        }

        .btn-apply {
            background: var(--primary-color);
            color: white;
        }

        .btn-apply:hover {
            background: #e65c00;
            transform: translateY(-2px);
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

        .info-list {
            list-style: none;
            margin-top: 1.5rem;
            padding-top: 1.5rem;
            border-top: 1px solid #2a2a2a;
        }

        .info-list li {
            display: flex;
            justify-content: space-between;
            margin-bottom: 1rem;
            font-size: 0.95rem;
        }

        .info-label {
            color: #888;
        }

        .info-value {
            color: white;
            font-weight: 500;
        }

        .client-profile {
            display: flex;
            align-items: center;
            gap: 1rem;
            margin-bottom: 1rem;
        }

        .client-avatar {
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

        .client-details h4 {
            color: white;
            font-size: 1rem;
            margin-bottom: 0.2rem;
        }

        .verification-badge {
            font-size: 0.8rem;
            color: #2ecc71;
            display: flex;
            align-items: center;
            gap: 0.3rem;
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
            <a href="{{ route('marketplace') }}">Marketplace</a>
            <a href="{{ route('contracts') }}" class="active">Contracts</a>
            <a href="{{ route('forum') }}">Forum</a>
            <a href="{{ route('profile') }}">Profile</a>
        </nav>
        <a href="{{ route('contracts.create') }}" class="btn-secondary">Create Contract</a>
    </header>

    <div class="main-wrapper">
        <!-- Breadcrumb -->
        <div class="breadcrumb">
            <a href="{{ route('home') }}">Home</a> &nbsp;/&nbsp;
            <a href="{{ route('contracts') }}">Contracts</a> &nbsp;/&nbsp;
            <span style="color: #ccc;">{{ \Illuminate\Support\Str::limit($contract->title, 30) }}</span>
        </div>

        <div class="content-grid">
            <!-- Left Column: Main Content -->
            <div class="main-content">
                <div class="details-card">
                    <div class="details-header">
                        <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 1rem;">
                            <h1 class="contract-title">{{ $contract->title }}</h1>
                        </div>
                        <div class="meta-info">
                            <span class="status-badge status-open">{{ $contract->status }}</span>
                            <div class="meta-item">
                                <i class="far fa-clock"></i>
                                <span>Posted {{ $contract->created_at->diffForHumans() }}</span>
                            </div>
                            <div class="meta-item">
                                <i class="fas fa-hashtag"></i>
                                <span>ID: CTR-{{ $contract->id }}</span>
                            </div>
                        </div>
                    </div>

                    <h3 class="section-heading"><i class="fas fa-align-left"></i> Project Overview</h3>
                    <div class="description-text">
                        {!! nl2br(e($contract->description)) !!}
                    </div>

                    @if($contract->client_name || $contract->contractor_name)
                    <div style="margin-top: 2.5rem;">
                        <h3 class="section-heading"><i class="fas fa-users"></i> Parties Involved</h3>
                        <div class="description-text">
                            <p style="margin-bottom: 0.5rem;"><strong>Principal (Client):</strong> {{ $contract->client_name ?? 'N/A' }}</p>
                            <p><strong>Provider (Contractor):</strong> {{ $contract->contractor_name ?? 'N/A' }}</p>
                        </div>
                    </div>
                    @endif

                    @if($contract->terms_conditions)
                    <div style="margin-top: 2.5rem;">
                        <h3 class="section-heading"><i class="fas fa-gavel"></i> Terms & Conditions</h3>
                        <div class="description-text">
                            {!! nl2br(e($contract->terms_conditions)) !!}
                        </div>
                    </div>
                    @endif

                    <div style="margin-top: 2.5rem;">
                        <h3 class="section-heading"><i class="fas fa-paperclip"></i> Attachments & Resources</h3>
                        @if($contract->file_path)
                            <div class="attachment-box">
                                <div class="file-info">
                                    <i class="fas fa-file-pdf file-icon"></i>
                                    <div>
                                        <div style="color: white; font-weight: 500;">Project Specification Document</div>
                                        <div style="color: #666; font-size: 0.8rem;">Click to view or download</div>
                                    </div>
                                </div>
                                <div>
                                    <a href="{{ asset('storage/' . $contract->file_path) }}" target="_blank" style="color: #ccc; margin-right: 1rem; text-decoration: none;" title="View"><i class="fas fa-eye"></i></a>
                                    <a href="{{ asset('storage/' . $contract->file_path) }}" download style="color: var(--primary-color); text-decoration: none;" title="Download"><i class="fas fa-download"></i></a>
                                </div>
                            </div>
                        @else
                            <p style="color: #666; font-style: italic;">No documents attached to this contract.</p>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Right Column: Sidebar -->
            <aside class="sidebar-wrapper">
                <!-- Action Card -->
                <div class="sidebar-card">
                    <div class="budget-label">Estimated Budget</div>
                    <div class="budget-amount">${{ number_format($contract->amount) }}</div>
                    
                    @if(Auth::id() == $contract->user_id)
                        <a href="{{ route('contracts.edit', $contract->id) }}" class="action-btn" style="display:block; text-decoration:none; background:#444; color:white; border:1px solid #555;">Edit Contract</a>
                    @else
                        <button class="action-btn btn-apply">Submit Proposal</button>
                        <button class="action-btn btn-contact">Contact Client</button>
                    @endif

                    <ul class="info-list">
                        @if($contract->payment_terms)
                        <li>
                            <span class="info-label"><i class="fas fa-money-bill-wave"></i> Payment Terms</span>
                            <span class="info-value" style="text-align: right; max-width: 150px;">{{ $contract->payment_terms }}</span>
                        </li>
                        @endif
                        <li>
                            <span class="info-label"><i class="far fa-calendar-alt"></i> Start Date</span>
                            <span class="info-value">{{ $contract->start_date ? \Carbon\Carbon::parse($contract->start_date)->format('M d, Y') : 'TBD' }}</span>
                        </li>
                        <li>
                            <span class="info-label"><i class="far fa-flag"></i> Deadline</span>
                            <span class="info-value">{{ $contract->end_date ? \Carbon\Carbon::parse($contract->end_date)->format('M d, Y') : 'Flexible' }}</span>
                        </li>
                    </ul>
                </div>

                <!-- Client Info Card -->
                <div class="sidebar-card">
                    <h3 class="section-heading" style="font-size: 1rem; margin-bottom: 1.5rem;">About the Client</h3>
                    <div class="client-profile">
                        <div class="client-avatar">
                            <i class="fas fa-user-tie"></i>
                        </div>
                        <div class="client-details">
                            <h4>{{ $contract->user->name ?? 'Unknown Client' }}</h4>
                            <div class="verification-badge">
                                <i class="fas fa-check-circle"></i> Verified Payment
                            </div>
                        </div>
                    </div>
                    
                    <div style="font-size: 0.9rem; color: #888; margin-top: 1rem;">
                        <div style="margin-bottom: 0.5rem;">
                            <i class="fas fa-map-marker-alt" style="width: 20px; text-align: center;"></i> Member since {{ $contract->user->created_at->format('Y') }}
                        </div>
                        <div>
                            <i class="fas fa-envelope" style="width: 20px; text-align: center;"></i> {{ $contract->user->email ?? 'Hidden' }}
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

    <script src="{{ asset('js/script.js') }}"></script>
</body>

</html>