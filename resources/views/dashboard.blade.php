<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard | MechTrade</title>
    <link rel="stylesheet" href="{{ asset('css/styles.css') }}">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>

<body>

    <!-- Dashboard Nav -->
    <header class="dashboard-header">
        <div class="mobile-toggle" id="sidebar-toggle">
            <i class="fas fa-bars"></i>
        </div>
        <a href="{{ route('home') }}" class="dashboard-logo-link">
            <div class="logo">
                MECH<span style="color:white;">TRADE</span>
                <span class="dash-label">DASHBOARD</span>
            </div>
        </a>
        <div class="nav-links">
            <span id="user-greeting">Welcome</span>
            <button onclick="event.preventDefault(); document.getElementById('logout-form').submit();" class="btn-secondary small">Logout</button>
            <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none" style="display: none;">
                @csrf
            </form>
        </div>
    </header>

    <div class="dashboard-container">

        <!-- Sidebar -->
        <aside class="dash-sidebar">
            <div class="user-profile-card">
                <div class="avatar-circle">
                    <i class="fas fa-user"></i>
                </div>
                <h3 id="profile-name">User Name</h3>
                <span class="role-badge" id="profile-role">Customer</span>
            </div>

            <nav class="dash-nav">
                <a href="#" class="active"><i class="fas fa-home"></i> Overview</a>
                <a href="#"><i class="fas fa-box"></i> My Orders</a>
                <a href="#"><i class="fas fa-file-contract"></i> Contracts</a>
                <a href="#"><i class="fas fa-cog"></i> Settings</a>
            </nav>
        </aside>

        <!-- Main Content -->
        <main class="dash-content">
            <div class="dash-header">
                <h1 id="dash-title">Overview</h1>
                <p>Here is what's happening with your account today.</p>
            </div>

            <div id="dashboard-dynamic-content">
                <!-- Content injected by JS -->
            </div>

            <!-- ROLE TEMPLATES -->

            <!-- 1. CUSTOMER TEMPLATE -->
            <template id="tpl-Customer">
                <div class="dash-grid-stats">
                    <div class="card stat-card">
                        <i class="fas fa-shopping-bag"></i>
                        <div class="stat-info">
                            <h3>Active Orders</h3>
                            <p class="stat-num">3</p>
                        </div>
                    </div>
                    <div class="card stat-card">
                        <i class="fas fa-file-invoice-dollar"></i>
                        <div class="stat-info">
                            <h3>Total Spent</h3>
                            <p class="stat-num">$12,450</p>
                        </div>
                    </div>
                    <div class="card stat-card">
                        <i class="fas fa-ticket-alt"></i>
                        <div class="stat-info">
                            <h3>Support Tickets</h3>
                            <p class="stat-num">1 Open</p>
                        </div>
                    </div>
                </div>

                <div class="content-section">
                    <h2><i class="fas fa-box"></i> Recent Orders</h2>
                    <div class="table-responsive">
                        <table class="data-table">
                            <thead>
                                <tr>
                                    <th>Order ID</th>
                                    <th>Item</th>
                                    <th>Date</th>
                                    <th>Status</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>#ORD-2024-001</td>
                                    <td>Hydraulic Pump X200</td>
                                    <td>Oct 24, 2025</td>
                                    <td><span class="status-badge shipped">Shipped</span></td>
                                    <td><button class="btn-secondary small">Track</button></td>
                                </tr>
                                <tr>
                                    <td>#ORD-2024-002</td>
                                    <td>Industrial Safety Gear</td>
                                    <td>Oct 20, 2025</td>
                                    <td><span class="status-badge delivered"
                                            style="color:#69db7c; border-color:#69db7c; background: rgba(105, 219, 124, 0.1);">Delivered</span>
                                    </td>
                                    <td><button class="btn-secondary small">View</button></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </template>

            <!-- 2. VENDOR TEMPLATE -->
            <template id="tpl-Vendor">
                <div class="dash-grid-stats">
                    <div class="card stat-card">
                        <i class="fas fa-chart-line" style="color: #69db7c;"></i>
                        <div class="stat-info">
                            <h3>Total Revenue</h3>
                            <p class="stat-num" style="color: #69db7c;">$45,200</p>
                        </div>
                    </div>
                    <div class="card stat-card">
                        <i class="fas fa-box-open"></i>
                        <div class="stat-info">
                            <h3>Active Listings</h3>
                            <p class="stat-num">12</p>
                        </div>
                    </div>
                    <div class="card stat-card">
                        <i class="fas fa-file-signature"></i>
                        <div class="stat-info">
                            <h3>Pending Contracts</h3>
                            <p class="stat-num">4</p>
                        </div>
                    </div>
                </div>

                <div class="content-section">
                    <div class="section-header-flex">
                        <h2><i class="fas fa-tag"></i> Active Listings</h2>
                        <a href="{{ route('marketplace.create') }}" class="btn-primary small"><i
                                class="fas fa-plus"></i> Add New</a>
                    </div>
                    <div class="table-responsive">
                        <table class="data-table">
                            <thead>
                                <tr>
                                    <th>Image</th>
                                    <th>Product Name</th>
                                    <th>Price</th>
                                    <th>Views</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>
                                        <div class="avatar-small"><i class="fas fa-cog"></i></div>
                                    </td>
                                    <td>Heavy Duty Excavator Part</td>
                                    <td>$1,200</td>
                                    <td>342</td>
                                    <td><span class="status-badge active">Active</span></td>
                                    <td><button class="action-btn-small"><i class="fas fa-edit"></i></button></td>
                                </tr>
                                <tr>
                                    <td>
                                        <div class="avatar-small"><i class="fas fa-tools"></i></div>
                                    </td>
                                    <td>CNC Milling Machine</td>
                                    <td>$15,000</td>
                                    <td>1,204</td>
                                    <td><span class="status-badge active">Active</span></td>
                                    <td><button class="action-btn-small"><i class="fas fa-edit"></i></button></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </template>

            <!-- 3. INDUSTRY TEMPLATE -->
            <template id="tpl-Industry">
                <div class="dash-grid-stats">
                    <div class="card stat-card">
                        <i class="fas fa-network-wired"></i>
                        <div class="stat-info">
                            <h3>Active Projects</h3>
                            <p class="stat-num">8</p>
                        </div>
                    </div>
                    <div class="card stat-card">
                        <i class="fas fa-users-cog"></i>
                        <div class="stat-info">
                            <h3>Contractors Hired</h3>
                            <p class="stat-num">15</p>
                        </div>
                    </div>
                    <div class="card stat-card">
                        <i class="fas fa-clipboard-check"></i>
                        <div class="stat-info">
                            <h3>Compliance</h3>
                            <p class="stat-num" style="color: #69db7c;">98%</p>
                        </div>
                    </div>
                </div>

                <div class="content-section">
                    <h2><i class="fas fa-project-diagram"></i> Project Milestones</h2>
                    <!-- Reuse history block style -->
                    <div class="history-block">
                        <h4><i class="fas fa-building"></i> Plant Expansion - Phase 2</h4>
                        <div class="timeline" style="margin-top: 1rem;">
                            <div class="timeline-item">
                                <div class="timeline-icon"><i class="fas fa-check"></i></div>
                                <div class="timeline-content">
                                    <h4>Foundation Laid</h4>
                                    <p>completed by BuildCorp Ltd.</p>
                                    <span class="time">Oct 15, 2025</span>
                                </div>
                            </div>
                            <div class="timeline-item">
                                <div class="timeline-icon secondary"><i class="fas fa-hammer"></i></div>
                                <div class="timeline-content">
                                    <h4>Structural Steel Install</h4>
                                    <p>In Progress - 60% Complete</p>
                                    <span class="time">Due: Nov 01, 2025</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </template>

            <!-- 4. ADMIN TEMPLATE -->
            <template id="tpl-Admin">
                <div class="dash-grid-stats">
                    <div class="card stat-card">
                        <i class="fas fa-users"></i>
                        <div class="stat-info">
                            <h3>Total Users</h3>
                            <p class="stat-num">1,240</p>
                        </div>
                    </div>
                    <div class="card stat-card">
                        <i class="fas fa-money-bill-wave"></i>
                        <div class="stat-info">
                            <h3>Platform Revenue</h3>
                            <p class="stat-num">$120k</p>
                        </div>
                    </div>
                    <div class="card stat-card">
                        <i class="fas fa-exclamation-circle" style="color: #ff8787;"></i>
                        <div class="stat-info">
                            <h3>Flagged Content</h3>
                            <p class="stat-num" style="color: #ff8787;">5 Items</p>
                        </div>
                    </div>
                </div>

                <div class="content-section">
                    <h2>User Management</h2>
                    <div class="table-responsive">
                        <table class="data-table">
                            <thead>
                                <tr>
                                    <th>User</th>
                                    <th>Role</th>
                                    <th>Joined</th>
                                    <th>Status</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>John Doe</td>
                                    <td>Vendor</td>
                                    <td>Jan 10, 2026</td>
                                    <td><span class="status-badge active">Verified</span></td>
                                    <td><button class="btn-secondary small"
                                            style="border-color:#ff8787; color:#ff8787;">Ban</button></td>
                                </tr>
                                <tr>
                                    <td>Acme Corp</td>
                                    <td>Industry</td>
                                    <td>Jan 12, 2026</td>
                                    <td><span class="status-badge pending">Pending</span></td>
                                    <td><button class="btn-secondary small">Approve</button></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </template>

            <!-- ==========================
                 SUB-VIEW TEMPLATES 
                 ========================== -->

            <!-- Settings (Shared) -->
            <template id="tpl-Settings">
                <div class="content-section">
                    <h2><i class="fas fa-cog"></i> Account Settings</h2>
                    <div class="card" style="max-width: 600px;">
                        <form onsubmit="event.preventDefault(); showToast('Settings Saved', 'success');">
                            <div class="form-group">
                                <label>Display Name</label>
                                <input type="text" value="User Name" class="form-control">
                            </div>
                            <div class="form-group">
                                <label>Email Address</label>
                                <input type="email" value="user@example.com" class="form-control" disabled>
                            </div>
                            <div class="form-group">
                                <label>Change Password</label>
                                <input type="password" placeholder="New Password" class="form-control">
                            </div>
                            <div class="form-actions" style="margin-top: 1.5rem;">
                                <button class="btn-primary">Save Changes</button>
                            </div>
                        </form>
                    </div>
                </div>
            </template>

            <!-- Customer: My Orders -->
            <template id="tpl-My-Orders">
                <div class="content-section">
                    <h2><i class="fas fa-box"></i> My Orders</h2>
                    <div class="table-responsive">
                        <table class="data-table">
                            <thead>
                                <tr>
                                    <th>Order ID</th>
                                    <th>Item</th>
                                    <th>Date</th>
                                    <th>Amount</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>#ORD-4921</td>
                                    <td>Hydraulic Pump X2</td>
                                    <td>Jan 15, 2026</td>
                                    <td>$1,200</td>
                                    <td><span class="status-badge active">Shipped</span></td>
                                </tr>
                                <tr>
                                    <td>#ORD-4918</td>
                                    <td>Steel Bearings (Bulk)</td>
                                    <td>Jan 10, 2026</td>
                                    <td>$450</td>
                                    <td><span class="status-badge complete">Delivered</span></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </template>

            <!-- Vendor: My Listings -->
            <template id="tpl-My-Listings">
                <div class="content-section">
                    <div class="section-header-flex">
                        <h2><i class="fas fa-tag"></i> Active Listings</h2>
                        <button class="btn-primary small"><i class="fas fa-plus"></i> Add New</button>
                    </div>
                    <div class="table-responsive">
                        <table class="data-table">
                            <thead>
                                <tr>
                                    <th>Image</th>
                                    <th>Title</th>
                                    <th>Price</th>
                                    <th>Views</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>
                                        <div class="avatar-small" style="border-radius:4px;"><i class="fas fa-cogs"></i>
                                        </div>
                                    </td>
                                    <td>CNC Lathe Machine</td>
                                    <td>$15,000</td>
                                    <td>1,240</td>
                                    <td><button class="btn-secondary small">Edit</button></td>
                                </tr>
                                <tr>
                                    <td>
                                        <div class="avatar-small" style="border-radius:4px;"><i class="fas fa-bolt"></i>
                                        </div>
                                    </td>
                                    <td>Industrial Generator</td>
                                    <td>$8,500</td>
                                    <td>850</td>
                                    <td><button class="btn-secondary small">Edit</button></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </template>

            <!-- Admin: Users (Dynamic Placeholder - Logic in JS) -->
            <template id="tpl-Users">
                <div class="content-section">
                    <h2><i class="fas fa-users"></i> Registered Users</h2>
                    <div class="table-responsive">
                        <table class="data-table" id="admin-users-table">
                            <thead>
                                <tr>
                                    <th>User</th>
                                    <th>Role</th>
                                    <th>Status</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <!-- JS Populated -->
                            </tbody>
                        </table>
                    </div>
                </div>
            </template>

        </main>
    </div>

    <script src="{{ asset('js/script.js') }}"></script>
    <!-- <script src="{{ asset('js/auth.js') }}"></script> -->
    <script>
        window.laravelUser = {
            name: "{{ Auth::user()->name }}",
            email: "{{ Auth::user()->email }}",
            role: "{{ Auth::user()->account_type === 'individual' ? 'Customer' : ucfirst(Auth::user()->account_type ?? 'Customer') }}"
        };
    </script>
    <script src="{{ asset('js/dashboard.js') }}"></script>
</body>

</html>