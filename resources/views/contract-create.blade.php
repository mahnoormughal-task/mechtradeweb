<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Contract | MechTrade</title>
    <link rel="stylesheet" href="{{ asset('css/styles.css') }}">
    <link
        href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;800&family=Playfair+Display:wght@700&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <!-- html2pdf Library -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>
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
            <a href="{{ route('forum') }}">Forum</a>
            <a href="{{ route('dashboard') }}">Dashboard</a>
        </nav>
        <div class="header-actions">
            <button class="btn-secondary" onclick="generatePDF()"><i class="fas fa-file-pdf"></i> Download PDF</button>
        </div>
    </header>

    <!-- Main Container -->
    <div class="create-contract-wrapper">

        <!-- Left Side: Editor Form -->
        <div class="editor-panel">
            <div class="editor-header">
                <h2><i class="fas fa-pen-nib"></i> Contract Details</h2>
                <p>Fill in the details below to generate your legal agreement.</p>
            </div>

            <form id="contract-form" action="{{ route('contracts.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <input type="hidden" name="status" value="active">

                <!-- Section: Header -->
                <div class="form-section">
                    <h3>Agreement Title</h3>
                    <div class="form-group">
                        <label>Contract Title</label>
                        <input type="text" id="input-title" name="title" placeholder="e.g. Industrial Machinery Lease Agreement"
                            value="Industrial Service Agreement" required>
                    </div>
                    <div class="form-row">
                        <div class="form-group">
                            <label>Agreement Date</label>
                            <input type="date" id="input-date">
                        </div>
                        <div class="form-group">
                            <label>Contract ID</label>
                            <input type="text" id="input-id" value="MT-2026-001" readonly>
                        </div>
                    </div>
                </div>

                <!-- Section: Parties -->
                <div class="form-section">
                    <h3>Parties Involved</h3>
                    <div class="form-group">
                        <label>Client Name (The "Principal")</label>
                        <input type="text" id="input-client" name="client_name" placeholder="e.g. Acme Industries Ltd.">
                    </div>
                    <div class="form-group">
                        <label>Contractor Name (The "Provider")</label>
                        <input type="text" id="input-contractor" name="contractor_name" placeholder="e.g. John Doe Engineering">
                    </div>
                </div>

                <!-- Section: Project Scope -->
                <div class="form-section">
                    <h3>Scope of Work</h3>
                    <div class="form-group">
                        <label>Service Description</label>
                        <textarea id="input-description" name="description" rows="4"
                            placeholder="Describe the services to be provided..."></textarea>
                    </div>
                    <div class="form-row">
                        <div class="form-group">
                            <label>Start Date</label>
                            <input type="date" id="input-start" name="start_date">
                        </div>
                        <div class="form-group">
                            <label>End Date</label>
                            <input type="date" id="input-end" name="end_date">
                        </div>
                    </div>
                </div>

                <!-- Section: Financials -->
                <div class="form-section">
                    <h3>Financial Terms</h3>
                    <div class="form-row">
                        <div class="form-group">
                            <label>Total Value ($)</label>
                            <input type="number" id="input-value" name="amount" placeholder="0.00" step="0.01" required>
                        </div>
                        <div class="form-group">
                            <label>Payment Schedule</label>
                            <select id="input-payment-terms" name="payment_terms">
                                <option value="50% Upfront, 50% on Completion">50% Upfront, 50% on Completion</option>
                                <option value="100% on Completion">100% on Completion</option>
                                <option value="Monthly Milestones">Monthly Milestones</option>
                                <option value="Net 30 Days">Net 30 Days</option>
                            </select>
                        </div>
                    </div>
                </div>

                <!-- Section: Legal -->
                <div class="form-section">
                    <h3>Terms & Conditions</h3>
                    <div class="form-group">
                        <label>Clauses</label>
                        <textarea id="input-terms" name="terms_conditions" rows="6" placeholder="Enter standard legal clauses here...">1. Confidentiality: Both parties agree to keep all proprietary information confidential.
2. Termination: Either party may terminate this agreement with 30 days written notice.
3. Liability: The Provider shall not be liable for indirect or consequential damages.
4. Jurisdiction: This agreement is governed by the laws of the State of New York.</textarea>
                    </div>
                </div>

                <!-- Section: Appendices -->
                <div class="form-section">
                    <h3>Attachments</h3>
                    <div class="form-group">
                        <label>Appendix Documents (PDF/Images)</label>
                        <input type="file" id="input-files" name="contract_file" class="file-input-custom">
                    </div>
                </div>

                <div class="form-actions">
                    <button type="submit" class="btn-primary w-100" onclick="document.querySelector('input[name=status]').value='active'">Publish Contract</button>
                    <button type="submit" class="btn-secondary w-100" onclick="document.querySelector('input[name=status]').value='draft'">Save Draft</button>
                </div>
            </form>
        </div>

        <!-- Right Side: Live Preview -->
        <div class="preview-panel">
            <div class="preview-header-bar">
                <span><i class="fas fa-eye"></i> Live Preview</span>
                <span class="paper-label">A4 SCALE</span>
            </div>

            <div class="scroll-container">
                <div id="contract-paper" class="contract-paper">
                    <!-- Letterhead -->
                    <div class="paper-header">
                        <div class="paper-logo">MECH<span style="color:#ff6b00;">TRADE</span></div>
                        <div class="paper-meta">
                            <p><strong>Ref Code:</strong> <span id="display-id">MT-2026-001</span></p>
                            <p><strong>Date:</strong> <span id="display-date">Select Date</span></p>
                        </div>
                    </div>

                    <hr class="paper-divider">

                    <!-- Title -->
                    <h1 id="display-title" class="doc-title">Industrial Service Agreement</h1>

                    <!-- Introduction -->
                    <div class="doc-section">
                        <p>This Agreement is entered into on <span id="display-date-intro"
                                class="highlight-text">[Date]</span>, by and between:</p>

                        <div class="parties-grid">
                            <div class="party-box">
                                <h5>The Principal</h5>
                                <p id="display-client" class="highlight-text">[Client Name]</p>
                            </div>
                            <div class="party-box">
                                <h5>The Provider</h5>
                                <p id="display-contractor" class="highlight-text">[Contractor Name]</p>
                            </div>
                        </div>
                    </div>

                    <!-- Scope -->
                    <div class="doc-section">
                        <h4>1. Scope of Work</h4>
                        <p id="display-description">The Provider agrees to perform the following services...</p>
                        <p><strong>Term:</strong> From <span id="display-start">[Start Date]</span> to <span
                                id="display-end">[End Date]</span>.</p>
                    </div>

                    <!-- Financials -->
                    <div class="doc-section">
                        <h4>2. Financial Terms</h4>
                        <p>The Principal agrees to pay the Provider a total sum of <strong>$<span
                                    id="display-value">0.00</span></strong>.</p>
                        <p><strong>Payment Terms:</strong> <span id="display-payment-terms">50% Upfront, 50% on
                                Completion</span>.</p>
                    </div>

                    <!-- Terms -->
                    <div class="doc-section">
                        <h4>3. Terms & Conditions</h4>
                        <div id="display-terms" class="terms-text">
                            <!-- Terms go here -->
                        </div>
                    </div>

                    <!-- Signatures -->
                    <div class="signatures-section">
                        <div class="signature-block">
                            <div class="sig-line"></div>
                            <p><strong>Principal Signature</strong></p>
                            <p id="display-client-sig" class="sig-name">[Client Name]</p>
                        </div>
                        <div class="signature-block">
                            <div class="sig-line"></div>
                            <p><strong>Provider Signature</strong></p>
                            <p id="display-contractor-sig" class="sig-name">[Contractor Name]</p>
                        </div>
                    </div>

                    <!-- Footer -->
                    <div class="paper-footer">
                        <p>Generated via MechTrade Platform</p>
                    </div>

                </div>
            </div>
        </div>

    </div>

    <!-- <script src="{{ asset('js/auth.js') }}"></script> -->
    <script src="{{ asset('js/script.js') }}"></script>
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            // const user = checkSession();
            // if (!user) {
            //     showToast('Login required', 'info');
            //     setTimeout(() => {
            //         window.location.href = '{{ route('login') }}';
            //     }, 1000);
            //     return;
            // }
        });

        // Real-time Update Logic
        const inputs = {
            'input-title': ['display-title'],
            'input-id': ['display-id'],
            'input-date': ['display-date', 'display-date-intro'],
            'input-client': ['display-client', 'display-client-sig'],
            'input-contractor': ['display-contractor', 'display-contractor-sig'],
            'input-description': ['display-description'],
            'input-start': ['display-start'],
            'input-end': ['display-end'],
            'input-value': ['display-value'],
            'input-payment-terms': ['display-payment-terms'],
        };

        // Attach listeners
        for (const [inputId, displayIds] of Object.entries(inputs)) {
            const el = document.getElementById(inputId);
            if (el) {
                el.addEventListener('input', (e) => {
                    let val = e.target.value;
                    if (inputId === 'input-value') {
                        val = val ? parseFloat(val).toLocaleString() : '0.00';
                    }
                    displayIds.forEach(dId => {
                        const displayEl = document.getElementById(dId);
                        if (displayEl) displayEl.innerText = val || `[Value]`;
                    });
                });
            }
        }

        // Special handling for Terms (Textarea to Paragraphs)
        document.getElementById('input-terms').addEventListener('input', function (e) {
            const text = e.target.value;
            document.getElementById('display-terms').innerText = text;
        });

        // Initialize with default values
        document.getElementById('display-terms').innerText = document.getElementById('input-terms').value;

        // PDF Generation
        function generatePDF() {
            const element = document.getElementById('contract-paper');
            const opt = {
                margin: 0.5,
                filename: 'MechTrade_Contract.pdf',
                image: { type: 'jpeg', quality: 0.98 },
                html2canvas: { scale: 2 },
                jsPDF: { unit: 'in', format: 'letter', orientation: 'portrait' }
            };
            html2pdf().set(opt).from(element).save();
        }
    </script>
</body>

</html>