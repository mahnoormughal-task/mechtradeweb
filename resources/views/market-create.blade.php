<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Post Ad | MechTrade</title>
    <link rel="stylesheet" href="{{ asset('css/styles.css') }}">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        /* Layout & Grid */
        .create-layout-wrapper {
            max-width: 1400px;
            margin: 0 auto;
            padding: 100px 20px 40px;
            display: grid;
            grid-template-columns: 1fr 400px;
            gap: 2rem;
        }

        /* Editor Panel */
        .editor-panel {
            background: #1f1f1f;
            border-radius: 12px;
            border: 1px solid #333;
            padding: 2rem;
        }

        .editor-header {
            margin-bottom: 2rem;
            padding-bottom: 1rem;
            border-bottom: 1px solid #333;
        }

        .editor-header h2 {
            font-size: 1.5rem;
            color: white;
            margin-bottom: 0.5rem;
        }

        .editor-header p {
            color: #888;
        }

        .form-section {
            margin-bottom: 2rem;
        }

        .form-section h3 {
            color: var(--primary-color);
            margin-bottom: 1rem;
            font-size: 1.1rem;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 1.5rem;
        }

        /* Preview Panel */
        .preview-panel {
            position: sticky;
            top: 100px;
            height: fit-content;
        }

        .preview-header-bar {
            background: #333;
            color: #fff;
            padding: 0.5rem 1rem;
            border-radius: 8px 8px 0 0;
            font-size: 0.9rem;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        /* Preview Card */
        .preview-card {
            background: #1f1f1f;
            border-radius: 0 0 8px 8px;
            border: 1px solid #333;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0,0,0,0.5);
        }

        .preview-card-image {
            width: 100%;
            height: 250px;
            background: #252525;
            position: relative;
            overflow: hidden;
        }

        .preview-card-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .card-badge {
            position: absolute;
            top: 10px;
            right: 10px;
            background: rgba(0,0,0,0.7);
            color: white;
            padding: 4px 10px;
            border-radius: 4px;
            font-size: 0.8rem;
            backdrop-filter: blur(4px);
            border: 1px solid rgba(255,255,255,0.1);
        }

        .preview-card-content {
            padding: 1.5rem;
        }

        .preview-card-cat {
            font-size: 0.7rem;
            color: var(--primary-color);
            text-transform: uppercase;
            font-weight: 800;
            letter-spacing: 1px;
            margin-bottom: 0.5rem;
        }

        .preview-card-title {
            font-size: 1.3rem;
            font-weight: 700;
            color: white;
            margin-bottom: 0.5rem;
            line-height: 1.3;
        }

        .preview-card-meta {
            font-size: 0.9rem;
            color: #888;
            margin-bottom: 0.5rem;
        }

        .preview-card-price {
            font-size: 1.5rem;
            font-weight: 800;
            color: white;
            margin-top: 1rem;
            padding-top: 1rem;
            border-top: 1px solid #333;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        /* Image Upload Styles */
        .image-preview-container {
            width: 100%;
            height: 200px;
            background-color: #0f0f0f;
            border: 2px dashed #333;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            overflow: hidden;
            position: relative;
            transition: border-color 0.3s;
        }

        .image-preview-container:hover {
            border-color: var(--primary-color);
        }

        .image-preview-container img {
            max-width: 100%;
            max-height: 100%;
            object-fit: contain;
            display: none;
        }

        .upload-placeholder {
            text-align: center;
            color: #888;
        }

        .upload-placeholder i {
            font-size: 2rem;
            margin-bottom: 0.5rem;
            color: #555;
        }

        @media (max-width: 900px) {
            .create-layout-wrapper {
                grid-template-columns: 1fr;
            }
            .preview-panel {
                display: none;
            }
            .form-row {
                grid-template-columns: 1fr;
            }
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
            <a href="{{ route('contracts') }}">Contracts</a>
            <a href="{{ route('forum') }}">Forum</a>
            <a href="{{ route('dashboard') }}">Dashboard</a>
        </nav>
        <div class="header-actions">
            <a href="{{ route('marketplace') }}" class="btn-secondary small">Cancel</a>
        </div>
    </header>

    <!-- Main Container -->
    <div class="create-layout-wrapper">

        <!-- Left Side: Form -->
        <div class="editor-panel">
            <div class="editor-header">
                <h2><i class="fas fa-tag"></i> Listing Details</h2>
                <p>Create your marketplace listing.</p>
            </div>

            <form id="market-form" action="{{ route('marketplace.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="form-section">
                    <h3>Product Info</h3>
                    <div class="form-group">
                        <label>Product Title</label>
                        <input type="text" id="input-title" name="title" placeholder="e.g. Industrial Hydraulic Pump"
                            value="{{ old('title') }}" required>
                    </div>
                    <div class="form-row">
                        <div class="form-group">
                            <label>Price ($)</label>
                            <input type="number" id="input-price" name="price" placeholder="0.00" value="{{ old('price') }}" required step="0.01">
                        </div>
                        <div class="form-group">
                            <label>Condition</label>
                            <select id="input-condition" name="condition">
                                <option value="New">New</option>
                                <option value="Used - Good">Used - Good</option>
                                <option value="Used - Fair">Used - Fair</option>
                                <option value="Refurbished">Refurbished</option>
                                <option value="For Parts">For Parts</option>
                            </select>
                        </div>
                    </div>
                    <div class="form-row">
                        <div class="form-group">
                            <label>Brand / Manufacturer</label>
                            <input type="text" id="input-brand" name="brand" placeholder="e.g. Caterpillar" value="{{ old('brand') }}">
                        </div>
                        <div class="form-group">
                            <label>Category</label>
                            <select id="input-category" name="category">
                                <option value="Industrial Machinery">Industrial Machinery</option>
                                <option value="Construction Equipment">Construction Equipment</option>
                                <option value="Electrical Components">Electrical Components</option>
                                <option value="Tools & Parts">Tools & Parts</option>
                                <option value="Raw Materials">Raw Materials</option>
                                <option value="Safety Gear">Safety Gear</option>
                            </select>
                        </div>
                    </div>
                </div>

                <div class="form-section">
                    <h3>Location & Media</h3>
                     <div class="form-group">
                        <label>Location</label>
                        <input type="text" id="input-location" name="location" placeholder="e.g. New York, USA" value="{{ old('location') }}">
                    </div>
                    <div class="form-group">
                        <label>Product Image</label>
                        <div class="image-preview-container" onclick="document.getElementById('input-image').click()">
                            <img id="preview-img" src="" alt="Preview">
                            <div class="upload-placeholder" id="upload-placeholder">
                                <i class="fas fa-cloud-upload-alt"></i>
                                <p>Click to Upload Image</p>
                                <span style="font-size:0.8rem;">Max 5MB (JPG, PNG)</span>
                            </div>
                        </div>
                        <input type="file" id="input-image" name="image" class="file-input-custom" accept="image/*" style="display:none;">
                    </div>
                    <div class="form-group">
                        <label>Description</label>
                        <textarea id="input-desc" name="description" rows="5" placeholder="Describe the item specs, features, and condition details...">{{ old('description') }}</textarea>
                    </div>
                </div>

                <div class="form-actions" style="margin-top: 2rem;">
                    <button type="submit" class="btn-primary w-100">Publish Listing</button>
                </div>

            </form>
        </div>

        <!-- Right Side: Preview -->
        <div class="preview-panel">
            <div class="preview-header-bar">
                <span><i class="fas fa-eye"></i> Live Preview</span>
            </div>

            <!-- Vertical Preview Card -->
            <div class="preview-card">
                <div class="preview-card-image">
                    <img src="https://via.placeholder.com/400x300?text=Product+Image" alt="Preview" id="display-image">
                    <span class="card-badge" id="display-condition">New</span>
                </div>
                <div class="preview-card-content">
                    <div class="preview-card-cat" id="display-category">Industrial Machinery</div>
                    <h3 class="preview-card-title" id="display-title-text">Item Name</h3>
                    
                    <div class="preview-card-meta">
                        <i class="fas fa-map-marker-alt"></i> <span id="display-location">Available Globally</span>
                    </div>
                    
                    <div class="preview-card-meta">
                        <i class="fas fa-industry"></i> <span id="display-brand">N/A</span>
                    </div>

                    <div class="preview-card-price">
                        $<span id="display-price">0</span>
                    </div>
                </div>
            </div>

        </div>

    </div>

    <script src="{{ asset('js/script.js') }}"></script>
    <script>
        document.addEventListener('DOMContentLoaded', () => {
             // Image Upload Preview
            const imageInput = document.getElementById('input-image');
            const previewImg = document.getElementById('preview-img');
            const placeholder = document.getElementById('upload-placeholder');
            const displayImage = document.getElementById('display-image');

            imageInput.addEventListener('change', function(e) {
                const file = this.files[0];
                if (file) {
                    const reader = new FileReader();
                    reader.onload = function(e) {
                        previewImg.src = e.target.result;
                        previewImg.style.display = 'block';
                        placeholder.style.display = 'none';
                        displayImage.src = e.target.result; // Update card preview
                    }
                    reader.readAsDataURL(file);
                }
            });
        });

        // Real-time updates
        const inputs = {
            'input-title': 'display-title-text',
            'input-price': 'display-price',
            'input-condition': 'display-condition',
            'input-location': 'display-location',
            'input-brand': 'display-brand',
        };

        for (const [inputId, displayId] of Object.entries(inputs)) {
            const el = document.getElementById(inputId);
            if (el) {
                el.addEventListener('input', (e) => {
                    let val = e.target.value;
                    if (inputId === 'input-price') {
                        val = val ? parseFloat(val).toLocaleString() : '0';
                    }
                    const defaultText = inputId === 'input-price' ? '0' : (inputId === 'input-brand' ? 'N/A' : (inputId === 'input-location' ? 'Available Globally' : 'Item Name'));
                    document.getElementById(displayId).innerText = val || defaultText;
                });
            }
        }

        // Category specific logic
        document.getElementById('input-category').addEventListener('change', (e) => {
            document.getElementById('display-category').innerText = e.target.value;
        });

    </script>
</body>

</html>