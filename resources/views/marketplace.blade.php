<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Marketplace | MechTrade</title>
    <link rel="stylesheet" href="{{ asset('css/styles.css') }}">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.11.5/css/jquery.dataTables.min.css">
    <style>
        /* DataTables Customization */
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
        .dataTables_wrapper .dataTables_filter input, .dataTables_wrapper .dataTables_length select {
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
            vertical-align: middle;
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
            display: none; /* We use custom search */
        }
    </style>
</head>

<body>

    <!-- Navigation (Consistent) -->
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
            <a href="{{ route('dashboard') }}">Dashboard</a>
        </nav>
        <a href="{{ route('marketplace.create') }}" class="btn-primary">Post Ad</a>
    </header>

    <!-- Marketplace Banner -->
    <section class="market-banner">
        <h1>Global Marketplace</h1>
        <p>Browse premium industrial machinery, parts, and services.</p>
    </section>

    <!-- Marketplace Layout -->
    <div class="marketplace-container" style="padding-top: 4rem;">

        <!-- Sidebar Filters -->
        <aside class="sidebar">
            <div id="filter-panel">
                <div class="filter-group">
                    <h3><i class="fas fa-filter"></i> Filters</h3>
                </div>

                <div class="filter-group">
                    <h4>Categories</h4>
                    <ul class="filter-list">
                        <li><input type="checkbox" class="filter-cat" value="Industrial Machinery" id="cat1"> <label for="cat1">Industrial Machinery</label></li>
                        <li><input type="checkbox" class="filter-cat" value="Construction Equipment" id="cat2"> <label for="cat2">Construction Equipment</label></li>
                        <li><input type="checkbox" class="filter-cat" value="Electrical Components" id="cat3"> <label for="cat3">Electrical Components</label></li>
                        <li><input type="checkbox" class="filter-cat" value="Tools & Parts" id="cat4"> <label for="cat4">Tools & Parts</label></li>
                        <li><input type="checkbox" class="filter-cat" value="Raw Materials" id="cat5"> <label for="cat5">Raw Materials</label></li>
                        <li><input type="checkbox" class="filter-cat" value="Safety Gear" id="cat6"> <label for="cat6">Safety Gear</label></li>
                    </ul>
                </div>

                <div class="filter-group">
                    <h4>Condition</h4>
                    <ul class="filter-list">
                        <li><input type="checkbox" class="filter-cond" value="New" id="cond1"> <label for="cond1">New</label></li>
                        <li><input type="checkbox" class="filter-cond" value="Used - Good" id="cond2"> <label for="cond2">Used - Good</label></li>
                        <li><input type="checkbox" class="filter-cond" value="Used - Fair" id="cond3"> <label for="cond3">Used - Fair</label></li>
                        <li><input type="checkbox" class="filter-cond" value="Refurbished" id="cond4"> <label for="cond4">Refurbished</label></li>
                        <li><input type="checkbox" class="filter-cond" value="For Parts" id="cond5"> <label for="cond5">For Parts</label></li>
                    </ul>
                </div>

                <div class="filter-group">
                    <h4>Price Range (Max: $<span id="priceVal">100000</span>)</h4>
                    <input type="range" id="price-range" min="0" max="100000" value="100000" class="price-range" oninput="document.getElementById('priceVal').innerText = this.value">
                    <div class="price-labels">
                        <span>$0</span>
                        <span>$100k+</span>
                    </div>
                </div>
                
                <button type="button" id="apply-filters" class="btn-primary" style="width: 100%; margin-top: 1rem;">Apply Filters</button>
            </div>
        </aside>

        <!-- Main Content -->
        <main class="market-content">

            <!-- Search -->
            <div class="market-header">
                <div class="search-bar" style="width: 100%;">
                    <i class="fas fa-search"></i>
                    <input type="text" id="market-search" placeholder="Search for machinery, parts, services...">
                </div>
            </div>

            <!-- Yajra Table -->
            <div class="table-responsive">
                <table id="marketplace-table" class="display table-dark" style="width:100%">
                    <thead>
                        <tr>
                            <th>Image</th>
                            <th>Product Details</th>
                            <th>Price</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody></tbody>
                </table>
            </div>
        </main>
    </div>

    <!-- Footer (Consistent) -->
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
            var table = $('#marketplace-table').DataTable({
                processing: true,
                serverSide: true,
                ajax: {
                    url: "{{ route('marketplace') }}",
                    data: function (d) {
                        d.search = $('#market-search').val();
                        d.price_max = $('#price-range').val();
                        d.categories = $('.filter-cat:checked').map(function(){return $(this).val();}).get();
                        d.conditions = $('.filter-cond:checked').map(function(){return $(this).val();}).get();
                    }
                },
                columns: [
                    {data: 'image', name: 'image', orderable: false, searchable: false},
                    {data: 'title', name: 'title'},
                    {data: 'price', name: 'price'},
                    {data: 'action', name: 'action', orderable: false, searchable: false},
                ],
                dom: 'lrtip',
                language: {
                    paginate: {
                        previous: '<i class="fas fa-chevron-left"></i>',
                        next: '<i class="fas fa-chevron-right"></i>'
                    }
                }
            });

            // Apply Filters
            $('#apply-filters').click(function(){
                table.draw();
            });

            // Live Search
            $('#market-search').keyup(function(){
                table.draw();
            });

            // Auto-refresh on checkbox change (Optional, makes it feel snappier)
            $('.filter-cat, .filter-cond').change(function(){
                table.draw();
            });
        });
    </script>

</html>
