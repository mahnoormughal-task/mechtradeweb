<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Profile | MechTrade</title>
    <link rel="stylesheet" href="{{ asset('css/styles.css') }}">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        /* Extra inline styles for the edit page if needed */
        .input-with-icon {
            position: relative;
        }

        .input-with-icon i {
            position: absolute;
            left: 1rem;
            top: 50%;
            transform: translateY(-50%);
            color: #666;
        }

        .custom-file-upload {
            background: var(--dark-bg);
            border: 2px dashed #333;
            padding: 1.5rem;
            border-radius: 12px;
            text-align: center;
            cursor: pointer;
            transition: 0.3s;
        }

        .custom-file-upload:hover {
            border-color: var(--primary-color);
        }

        .file-info {
            display: block;
            margin-top: 8px;
            font-size: 0.75rem;
            color: #666;
        }

        .sticky-save-bar {
            position: sticky;
            bottom: 2rem;
            z-index: 100;
            backdrop-filter: blur(10px);
        }

        .content-section {
            background: var(--card-bg) !important;
            border: 1px solid #2a2a3e !important;
        }

        /* Themed Select Dropdown */
        select {
            appearance: none;
            -webkit-appearance: none;
            -moz-appearance: none;
            background-color: var(--dark-bg);
            background-image: url("data:image/svg+xml;charset=UTF-8,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='%23ff6b00' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3e%3cpolyline points='6 9 12 15 18 9'%3e%3c/polyline%3e%3c/svg%3e");
            background-repeat: no-repeat;
            background-position: right 1rem center;
            background-size: 1.2em;
            padding-right: 3rem;
            color: white;
            border: 1px solid #333;
        }

        select option {
            background-color: var(--card-bg);
            color: white;
        }

        .user-card-profile {
            background: var(--card-bg) !important;
            border: 1px solid #2a2a3e !important;
            padding: 1rem;
            border-radius: 12px;
        }

        .profile-stats {
            background: var(--card-bg) !important;
            border: 1px solid #333 !important;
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

    <div class="profile-container">
        <aside class="profile-sidebar">
            <div class="user-card-profile">
                <!-- Cover Photo Preview -->
                <div class="cover-preview"
                    style="height: 100px; background: {{ $user->cover_photo ? 'url(' . asset('storage/' . $user->cover_photo) . ')' : 'linear-gradient(135deg, #1e1e2d 0%, #2a2a3e 100%)' }}; background-size: cover; background-position: center; border-radius: 12px 12px 0 0; margin: -1rem -1rem 1rem -1rem;">
                </div>

                <div class="profile-avatar" id="sidebar-avatar"
                    style="{{ $user->profile_picture ? 'background-image: url(' . asset('storage/' . $user->profile_picture) . '); background-size: cover; background-position: center;' : '' }}">
                    @if(!$user->profile_picture)
                        <i class="fas fa-user"></i>
                    @endif
                </div>
                <h3 id="sidebar-name" style="margin-top: 0.5rem; color: white;">{{ $user->name }}</h3>
                <span class="role-badge" id="sidebar-role">{{ ucfirst($user->account_type ?? 'User') }}</span>
                <p id="sidebar-email" style="color:#aaa; margin-top:0.5rem; font-size:0.9rem;">{{ $user->email }}</p>
                <div style="margin-top: 1.5rem; border-top: 1px solid #333; padding-top: 1rem;">
                    <a href="{{ route('profile') }}" class="btn-secondary w-100"
                        style="text-align:center; display:block; padding: 0.8rem; text-decoration: none;">
                        <i class="fas fa-arrow-left" style="margin-right: 8px;"></i> Back
                    </a>
                </div>
            </div>

            <div class="profile-stats"
                style="margin-top: 1.5rem; background: #1a1a2e; padding: 1rem; border-radius: 12px; border: 1px solid #333;">
                <div class="stat-row" style="display: flex; justify-content: space-between; font-size: 0.9rem;">
                    <span>Profile strength</span>
                    <span style="color: var(--primary-color);">85%</span>
                </div>
                <div style="height: 6px; background: #333; border-radius: 3px; margin-top: 8px; overflow: hidden;">
                    <div style="width: 85%; height: 100%; background: var(--primary-color);"></div>
                </div>
            </div>
        </aside>

        <main class="profile-content">
            <div class="section-header-flex"
                style="margin-bottom: 2rem; display: flex; justify-content: space-between; align-items: flex-end;">
                <h2 class="section-heading" style="margin:0; font-size: 2rem;">Profile Settings</h2>
                <div class="last-updated" style="font-size: 0.85rem; color: #888;">
                    Member since {{ $user->created_at->format('M Y') }}
                </div>
            </div>

            @if($errors->any())
                <div class="alert alert-danger"
                    style="background: rgba(220, 53, 69, 0.1); border: 1px solid #dc3545; color: #dc3545; padding: 1rem; border-radius: 8px; margin-bottom: 1.5rem;">
                    <ul style="margin:0; padding-left: 1.2rem;">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="content-section">
                    <h3><i class="fas fa-user-circle"></i> Personal Information</h3>
                    <div class="form-row">
                        <div class="form-group">
                            <label>Full Name</label>
                            <input type="text" name="name" placeholder="E.g. John Doe"
                                value="{{ old('name', $user->name) }}" required>
                        </div>
                        <div class="form-group">
                            <label>Username</label>
                            <div class="input-with-icon">
                                <i class="fas fa-at"></i>
                                <input type="text" name="username" placeholder="johndoe"
                                    value="{{ old('username', $user->username) }}" style="padding-left: 2.5rem;">
                            </div>
                        </div>
                    </div>
                    <div class="form-row">
                        <div class="form-group">
                            <label>Email Address</label>
                            <input type="email" name="email" placeholder="john@example.com"
                                value="{{ old('email', $user->email) }}" required>
                        </div>
                        <div class="form-group">
                            <label>Phone Number</label>
                            <input type="tel" name="phone" placeholder="+92 300 1234567"
                                value="{{ old('phone', $user->phone) }}">
                        </div>
                    </div>
                    <div class="form-row">
                        <div class="form-group">
                            <label>Date of Birth</label>
                            <input type="date" name="dob"
                                value="{{ old('dob', $user->dob ? $user->dob->format('Y-m-d') : '') }}">
                        </div>
                        <div class="form-group">
                            <label>Gender</label>
                            <select name="gender">
                                <option value="" {{ old('gender', $user->gender) == '' ? 'selected' : '' }}>Select
                                </option>
                                <option value="Male" {{ old('gender', $user->gender) == 'Male' ? 'selected' : '' }}>Male
                                </option>
                                <option value="Female" {{ old('gender', $user->gender) == 'Female' ? 'selected' : '' }}>
                                    Female</option>
                                <option value="Other" {{ old('gender', $user->gender) == 'Other' ? 'selected' : '' }}>
                                    Other</option>
                            </select>
                        </div>
                    </div>
                    <div class="form-group">
                        <label>Pronouns</label>
                        <input type="text" name="pronouns" placeholder="e.g. He/Him, They/Them"
                            value="{{ old('pronouns', $user->pronouns) }}">
                    </div>
                </div>

                <div class="content-section">
                    <h3><i class="fas fa-camera"></i> Profile Media</h3>
                    <div class="form-row">
                        <div class="form-group">
                            <label>Profile Picture</label>
                            <div class="custom-file-upload">
                                <input type="file" name="profile_picture" accept="image/*"
                                    style="opacity: 0; position: absolute; width: 0;">
                                <div onclick="this.previousElementSibling.click()">
                                    <i class="fas fa-cloud-upload-alt"
                                        style="font-size: 1.5rem; margin-bottom: 0.5rem; color: var(--primary-color);"></i>
                                    <p>Click to upload Avatar</p>
                                    <span class="file-info">Max 2MB (JPG, PNG)</span>
                                </div>
                            </div>
                        </div>
                        <div class="form-group">
                            <label>Cover Photo</label>
                            <div class="custom-file-upload">
                                <input type="file" name="cover_photo" accept="image/*"
                                    style="opacity: 0; position: absolute; width: 0;">
                                <div onclick="this.previousElementSibling.click()">
                                    <i class="fas fa-image"
                                        style="font-size: 1.5rem; margin-bottom: 0.5rem; color: var(--primary-color);"></i>
                                    <p>Click to upload Banner</p>
                                    <span class="file-info">Max 4MB (Ideal: 1200x400)</span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="form-group">
                        <label>Professional Bio</label>
                        <textarea name="bio" rows="4"
                            placeholder="Briefly describe your expertise...">{{ old('bio', $user->bio) }}</textarea>
                    </div>
                </div>

                <div class="content-section">
                    <h3><i class="fas fa-lock"></i> Account Security</h3>
                    <p style="color: #888; font-size: 0.85rem; margin-bottom: 1.5rem;">To change password, provide both
                        fields. Otherwise leave blank.</p>
                    <div class="form-row">
                        <div class="form-group">
                            <label>Current Password</label>
                            <input type="password" name="current_password" placeholder="••••••••">
                        </div>
                        <div class="form-group">
                            <label>New Password</label>
                            <input type="password" name="new_password" placeholder="Min. 8 characters">
                        </div>
                    </div>
                </div>

                <div class="content-section">
                    <h3><i class="fas fa-globe"></i> Links & Socials</h3>
                    <div class="form-row">
                        <div class="form-group">
                            <label>Twitter URL</label>
                            <div class="input-with-icon">
                                <i class="fab fa-twitter" style="color: #1DA1F2;"></i>
                                <input type="url" name="twitter_url" placeholder="https://twitter.com/..."
                                    value="{{ old('twitter_url', $user->twitter_url) }}" style="padding-left: 2.5rem;">
                            </div>
                        </div>
                        <div class="form-group">
                            <label>LinkedIn URL</label>
                            <div class="input-with-icon">
                                <i class="fab fa-linkedin" style="color: #0A66C2;"></i>
                                <input type="url" name="linkedin_url" placeholder="https://linkedin.com/in/..."
                                    value="{{ old('linkedin_url', $user->linkedin_url) }}"
                                    style="padding-left: 2.5rem;">
                            </div>
                        </div>
                    </div>
                    <div class="form-row">
                        <div class="form-group">
                            <label>Personal/Company Website</label>
                            <div class="input-with-icon">
                                <i class="fas fa-link"></i>
                                <input type="url" name="website_url" placeholder="https://example.com"
                                    value="{{ old('website_url', $user->website_url) }}" style="padding-left: 2.5rem;">
                            </div>
                        </div>
                        <div class="form-group">
                            <label>Portfolio Link</label>
                            <div class="input-with-icon">
                                <i class="fas fa-briefcase"></i>
                                <input type="url" name="portfolio_url" placeholder="https://behance.net/..."
                                    value="{{ old('portfolio_url', $user->portfolio_url) }}"
                                    style="padding-left: 2.5rem;">
                            </div>
                        </div>
                    </div>
                </div>

                <div class="sticky-save-bar"
                    style="margin-top:2.5rem; background: var(--card-bg); padding: 1.5rem; border-radius: 12px; border: 1px solid #333; display:flex; gap:1rem; justify-content:flex-end; box-shadow: 0 10px 30px rgba(0,0,0,0.5);">
                    <a href="{{ route('profile') }}" class="btn-secondary"
                        style="padding: 0.8rem 2rem; border-radius: 6px; text-decoration: none;">Discard</a>
                    <button type="submit" class="btn-primary"
                        style="padding: 0.8rem 3rem; border-radius: 6px; font-weight: 700;">Save All Changes</button>
                </div>
            </form>
        </main>
    </div>

    <script src="{{ asset('js/script.js') }}"></script>
</body>

</html>