<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Contract | MechTrade</title>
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
                <h2><i class="fas fa-edit"></i> Edit Contract</h2>
                <p>Update the details of your agreement.</p>
            </div>

            <form id="contract-form" action="{{ route('contracts.update', $contract->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <input type="hidden" name="status" value="{{ $contract->status }}">

                <!-- Section: Header -->
                <div class="form-section">
                    <h3>Agreement Title</h3>
                    <div class="form-group">
                        <label>Contract Title</label>
                        <input type="text" id="input-title" name="title" value="{{ old('title', $contract->title) }}" required>
                    </div>
                    <div class="form-row">
                        <div class="form-group">
                            <label>Agreement Date</label>
                            <input type="date" id="input-date" value="{{ \Carbon\Carbon::parse($contract->created_at)->format('Y-m-d') }}">
                        </div>
                        <div class="form-group">
                            <label>Contract ID</label>
                            <input type="text" id="input-id" value="MT-{{ $contract->id }}" readonly>
                        </div>
                    </div>
                </div>

                <!-- Section: Parties -->
                <div class="form-section">
                    <h3>Parties Involved</h3>
                    <div class="form-group">
                        <label>Client Name (The "Principal")</label>
                        <input type="text" id="input-client" name="client_name" value="{{ old('client_name', $contract->client_name) }}">
                    </div>
                    <div class="form-group">
                        <label>Contractor Name (The "Provider")</label>
                        <input type="text" id="input-contractor" name="contractor_name" value="{{ old('contractor_name', $contract->contractor_name) }}">
                    </div>
                </div>

                <!-- Section: Project Scope -->
                <div class="form-section">
                    <h3>Scope of Work</h3>
                    <div class="form-group">
                        <label>Service Description</label>
                        <textarea id="input-description" name="description" rows="4">{{ old('description', $contract->description) }}</textarea>
                    </div>
                    <div class="form-row">
                        <div class="form-group">
                            <label>Start Date</label>
                            <input type="date" id="input-start" name="start_date" value="{{ old('start_date', $contract->start_date) }}">
                        </div>
                        <div class="form-group">
                            <label>End Date</label>
                            <input type="date" id="input-end" name="end_date" value="{{ old('end_date', $contract->end_date) }}">
                        </div>
                    </div>
                </div>

                <!-- Section: Financials -->
                <div class="form-section">
                    <h3>Financial Terms</h3>
                    <div class="form-row">
                        <div class="form-group">
                            <label>Total Value ($)</label>
                            <input type="number" id="input-value" name="amount" step="0.01" value="{{ old('amount', $contract->amount) }}" required>
                        </div>
                        <div class="form-group">
                            <label>Payment Schedule</label>
                            <select id="input-payment-terms" name="payment_terms">
                                <option value="50% Upfront, 50% on Completion" {{ old('payment_terms', $contract->payment_terms) == '50% Upfront, 50% on Completion' ? 'selected' : '' }}>50% Upfront, 50% on Completion</option>
                                <option value="100% on Completion" {{ old('payment_terms', $contract->payment_terms) == '100% on Completion' ? 'selected' : '' }}>100% on Completion</option>
                                <option value="Monthly Milestones" {{ old('payment_terms', $contract->payment_terms) == 'Monthly Milestones' ? 'selected' : '' }}>Monthly Milestones</option>
                                <option value="Net 30 Days" {{ old('payment_terms', $contract->payment_terms) == 'Net 30 Days' ? 'selected' : '' }}>Net 30 Days</option>
                            </select>
                        </div>
                    </div>
                </div>

                <!-- Section: Legal -->
                <div class="form-section">
                    <h3>Terms & Conditions</h3>
                    <div class="form-group">
                        <label>Clauses</label>
                        <textarea id="input-terms" name="terms_conditions" rows="6">{{ old('terms_conditions', $contract->terms_conditions) }}</textarea>
                    </div>
                </div>

                <!-- Section: Appendices -->
                <div class="form-section">
                    <h3>Attachments</h3>
                    @if($contract->file_path)
                        <div style="margin-bottom: 10px; font-size: 0.9rem; color: #ccc;">
                            Current file: <a href="{{ asset('storage/' . $contract->file_path) }}" target="_blank" style="color: var(--primary-color);">View File</a>
                        </div>
                    @endif
                    <div class="form-group">
                        <label>Update Document (Leave blank to keep current)</label>
                        <input type="file" id="input-files" name="contract_file" class="file-input-custom">
                    </div>
                </div>

                <div class="form-actions">
                    <button type="submit" class="btn-primary w-100" onclick="document.querySelector('input[name=status]').value='active'">Update Contract</button>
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
                            <p><strong>Ref Code:</strong> <span id="display-id">MT-{{ $contract->id }}</span></p>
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

    <script src="{{ asset('js/script.js') }}"></script>
    <script>
        document.addEventListener('DOMContentLoaded', () => {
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

            // Helper to trigger update
            function updateDisplay(inputId) {
                const el = document.getElementById(inputId);
                if (!el) return;
                
                let val = el.value;
                const displayIds = inputs[inputId];
                
                if (inputId === 'input-value') {
                    val = val ? parseFloat(val).toLocaleString() : '0.00';
                }
                
                displayIds.forEach(dId => {
                    const displayEl = document.getElementById(dId);
                    if (displayEl) displayEl.innerText = val || `[Value]`;
                });
            }

            // Attach listeners and Initial Trigger
            for (const inputId of Object.keys(inputs)) {
                const el = document.getElementById(inputId);
                if (el) {
                    el.addEventListener('input', (e) => updateDisplay(inputId));
                    updateDisplay(inputId); // Initial load to populate from DB values
                }
            }
            
            // Special handling for Terms
            const termsInput = document.getElementById('input-terms');
            if(termsInput) {
                document.getElementById('display-terms').innerText = termsInput.value;
                termsInput.addEventListener('input', function (e) {
                    document.getElementById('display-terms').innerText = e.target.value;
                });
            }
        });

        // PDF Generation
        function generatePDF() {
            const element = document.getElementById('contract-paper');
            const opt = {
                margin: 0.5,
                filename: 'MechTrade_Contract_Updated.pdf',
                image: { type: 'jpeg', quality: 0.98 },
                html2canvas: { scale: 2 },
                jsPDF: { unit: 'in', format: 'letter', orientation: 'portrait' }
            };
            html2pdf().set(opt).from(element).save();
        }
    </script>
</body>

</html>