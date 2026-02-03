<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contracts & Tenders | MechTrade</title>
    <link rel="stylesheet" href="{{ asset('css/styles.css') }}">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.11.5/css/jquery.dataTables.min.css">
    <style>
        /* DataTables Dark Theme Customization */
        .dataTables_wrapper {
            padding: 1rem;
            background: #1a1a1a;
            border-radius: 8px;
            border: 1px solid #333;
        }
        .dataTables_wrapper .dataTables_length, 
        .dataTables_wrapper .dataTables_filter, 
        .dataTables_wrapper .dataTables_info, 
        .dataTables_wrapper .dataTables_processing, 
        .dataTables_wrapper .dataTables_paginate {
            color: #ccc !important;
            margin-bottom: 1rem;
        }
        .dataTables_wrapper .dataTables_filter input {
            background: #0a0a0a;
            border: 1px solid #333;
            color: white;
            padding: 0.4rem;
            border-radius: 4px;
        }
        .dataTables_wrapper .dataTables_length select {
            background: #0a0a0a;
            border: 1px solid #333;
            color: white;
            padding: 0.4rem;
            border-radius: 4px;
        }
        table.dataTable {
            width: 100% !important;
            border-collapse: collapse !important;
            margin-bottom: 1rem !important;
        }
        table.dataTable thead th {
            border-bottom: 1px solid #333 !important;
            color: var(--primary-color) !important;
            padding: 1rem !important;
        }
        table.dataTable tbody td {
            background-color: #1f1f1f !important;
            color: #eee !important;
            border-bottom: 1px solid #333 !important;
            padding: 1rem !important;
        }
        table.dataTable tbody tr:hover td {
            background-color: #2a2a2a !important;
        }
        .dataTables_paginate .paginate_button {
            color: white !important;
            background: #333 !important;
            border: 1px solid #444 !important;
            border-radius: 4px !important;
            padding: 0.3rem 0.8rem !important;
            margin: 0 2px !important;
        }
        .dataTables_paginate .paginate_button.current {
            background: var(--primary-color) !important;
            color: white !important;
            border: none !important;
        }
        .dataTables_wrapper .dataTables_filter {
            display: none; /* We use custom filter */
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
        <div style="display:flex; gap:1rem;">
            <a href="{{ route('contracts.create') }}" class="btn-secondary">Create Contract</a>
            <a href="{{ route('marketplace.create') }}" class="btn-primary">Post Ad</a>
        </div>
    </header>

    <!-- Contract Banner -->
    <section class="contract-banner">
        <div class="overlay"></div>
        <div class="banner-content">
            <h1>Industrial Contracting</h1>
            <p>Secure Engineering Contracts & Tenders.</p>
        </div>
    </section>

    <!-- Main Content -->
    <div class="contract-container">

        <!-- Toggle Tabs -->
        <div class="contract-tabs">
            <button class="tab-btn {{ request('tab') == 'work' ? '' : 'active' }}" onclick="switchTab('hire')">I want to Hire</button>
            <button class="tab-btn {{ request('tab') == 'work' ? 'active' : '' }}" onclick="switchTab('work')">I want Work</button>
        </div>

        <!-- Section: Post Tender (Hire) -->
        <section id="hire-section" class="tab-content" style="display: {{ request('tab') == 'work' ? 'none' : 'block' }};">
            <div class="form-box">
                <h2><i class="fas fa-file-signature"></i> Post a Tender</h2>
                <p>Describe your project requirements to receive bids from verified engineering firms.</p>
                <form action="{{ route('contracts.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <input type="hidden" name="status" value="active">
                    <div class="form-group">
                        <label>Project Title</label>
                        <input type="text" name="title" placeholder="e.g. Factory HVAC Installation" required>
                    </div>
                    <div class="form-row">
                        <div class="form-group">
                            <label>Budget Estimate ($)</label>
                            <input type="number" name="amount" placeholder="50000" required>
                        </div>
                        <div class="form-group">
                            <label>Duration (Start - End)</label>
                            <div style="display: flex; gap: 0.5rem;">
                                <input type="date" name="start_date" placeholder="Start">
                                <input type="date" name="end_date" placeholder="End">
                            </div>
                        </div>
                    </div>
                    <div class="form-group">
                        <label>Detailed Description</label>
                        <textarea name="description" rows="5" placeholder="Include technical specifications..."></textarea>
                    </div>
                    <div class="form-group">
                         <label>Attachment (PDF/Image)</label>
                         <input type="file" name="contract_file">
                    </div>
                    <button type="submit" class="btn-primary" style="width: 100%;">Publish Tender</button>
                </form>
            </div>
        </section>

        <!-- Section: Active Tenders (Work) -->
        <section id="work-section" class="tab-content" style="display: {{ request('tab') == 'work' ? 'block' : 'none' }};">
            
            <!-- Filters -->
            <div class="filter-bar" style="background: #1a1a1a; padding: 1.5rem; border-radius: 8px; margin-bottom: 2rem; border: 1px solid #333;">
                <div style="display: flex; gap: 1rem; flex-wrap: wrap; align-items: flex-end;">
                    <div style="flex: 1; min-width: 200px;">
                        <label style="color: #888; margin-bottom: 0.5rem; display: block;">Search</label>
                        <input type="text" id="filter-search" placeholder="Search tenders..." style="width: 100%; padding: 0.8rem; background: #0a0a0a; border: 1px solid #333; color: white; border-radius: 4px;">
                    </div>
                    <div style="width: 150px;">
                        <label style="color: #888; margin-bottom: 0.5rem; display: block;">Min Budget</label>
                        <input type="number" id="filter-min" placeholder="$ Min" style="width: 100%; padding: 0.8rem; background: #0a0a0a; border: 1px solid #333; color: white; border-radius: 4px;">
                    </div>
                    <div style="width: 150px;">
                        <label style="color: #888; margin-bottom: 0.5rem; display: block;">Max Budget</label>
                        <input type="number" id="filter-max" placeholder="$ Max" style="width: 100%; padding: 0.8rem; background: #0a0a0a; border: 1px solid #333; color: white; border-radius: 4px;">
                    </div>
                    <button type="button" id="filter-btn" class="btn-primary" style="height: 46px;"><i class="fas fa-filter"></i> Filter</button>
                    <button type="button" id="clear-btn" class="btn-secondary" style="height: 46px;"><i class="fas fa-times"></i> Clear</button>
                </div>
            </div>

            <!-- Yajra DataTable -->
            <div class="table-responsive">
                <table id="contracts-table" class="display table-dark" style="width:100%">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Title</th>
                            <th>Client</th>
                            <th>Budget</th>
                            <th>Deadline</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody></tbody>
                </table>
            </div>
        </section>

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
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.datatables.net/1.11.5/js/jquery.dataTables.min.js"></script>
    <script>
        $(document).ready(function() {
            var table = $('#contracts-table').DataTable({
                processing: true,
                serverSide: true,
                ajax: {
                    url: "{{ route('contracts') }}",
                    data: function (d) {
                        d.budget_min = $('#filter-min').val();
                        d.budget_max = $('#filter-max').val();
                        d.search = $('#filter-search').val();
                    }
                },
                columns: [
                    {data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false},
                    {data: 'title', name: 'title'},
                    {data: 'user_name', name: 'user.name'},
                    {data: 'amount', name: 'amount'},
                    {data: 'end_date', name: 'end_date'},
                    {data: 'action', name: 'action', orderable: false, searchable: false},
                ],
                dom: 'lrtip', // Hide default search box
                language: {
                    paginate: {
                        previous: '<i class="fas fa-chevron-left"></i>',
                        next: '<i class="fas fa-chevron-right"></i>'
                    }
                }
            });

            $('#filter-btn').click(function(){
                table.draw();
            });

            $('#clear-btn').click(function(){
                $('#filter-min').val('');
                $('#filter-max').val('');
                $('#filter-search').val('');
                table.draw();
            });

            // Trigger search on enter key
            $('#filter-search').keypress(function(e){
                if(e.which == 13) {
                    table.draw();
                }
            });
        });

        function switchTab(tab) {
            // Hide all
            document.querySelectorAll('.tab-content').forEach(el => el.style.display = 'none');
            document.querySelectorAll('.tab-btn').forEach(el => el.classList.remove('active'));

            // Show active
            document.getElementById(tab + '-section').style.display = 'block';
            document.querySelector(`button[onclick="switchTab('${tab}')"]`).classList.add('active');
        }
    </script>
</body>

</html>
