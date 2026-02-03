<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MechTrade | Registration</title>
    <link rel="stylesheet" href="{{ asset('css/styles.css') }}">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        :root {
            --glass-bg: rgba(20, 20, 20, 0.8);
            --glass-border: rgba(255, 255, 255, 0.1);
        }

        body {
            background: radial-gradient(circle at center, #1a1a1a 0%, #0a0a0a 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 80px 20px 40px;
        }

        .reg-card {
            background: #151515;
            border: 1px solid #222;
            border-radius: 20px;
            width: 100%;
            max-width: 800px;
            padding: 40px;
            box-shadow: 0 30px 60px rgba(0, 0, 0, 0.8);
            animation: slideUp 0.6s ease-out;
        }

        @keyframes slideUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .reg-header {
            text-align: center;
            margin-bottom: 35px;
        }

        .reg-header h1 {
            font-size: 2.5rem;
            font-weight: 800;
            letter-spacing: -1px;
            margin-bottom: 10px;
        }

        .reg-header p {
            color: #888;
            font-size: 1.1rem;
        }

        .account-selector {
            display: flex;
            background: #111;
            padding: 5px;
            border-radius: 12px;
            margin-bottom: 30px;
            border: 1px solid #222;
        }

        .account-type {
            flex: 1;
            text-align: center;
            padding: 12px;
            cursor: pointer;
            border-radius: 10px;
            font-weight: 600;
            transition: 0.3s;
            color: #666;
        }

        .account-type.active {
            background: var(--primary-color);
            color: white;
            box-shadow: 0 4px 15px rgba(255, 107, 0, 0.3);
        }

        .form-section {
            display: none;
            animation: fadeIn 0.4s ease;
        }

        .form-section.active {
            display: block;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
            }

            to {
                opacity: 1;
            }
        }

        .grid-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
            margin-bottom: 20px;
        }

        @media (max-width: 600px) {
            .grid-row {
                grid-template-columns: 1fr;
            }
        }

        .input-group {
            margin-bottom: 20px;
        }

        .input-group label {
            display: block;
            margin-bottom: 8px;
            font-size: 0.9rem;
            font-weight: 600;
            color: #bbb;
        }

        .input-wrapper {
            position: relative;
        }

        .input-wrapper i {
            position: absolute;
            left: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: #444;
        }

        .input-wrapper input,
        .input-wrapper select {
            width: 100%;
            background: #151515;
            border: 1px solid #222;
            padding: 12px 15px 12px 45px;
            border-radius: 10px;
            color: white;
            transition: 0.3s;
        }

        .input-wrapper input:focus {
            border-color: var(--primary-color);
            outline: none;
            background: #1a1a1a;
        }

        .upload-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
            gap: 15px;
            margin-top: 10px;
        }

        .upload-box {
            background: #111;
            border: 2px dashed #333;
            border-radius: 12px;
            padding: 20px;
            text-align: center;
            cursor: pointer;
            transition: 0.3s;
            position: relative;
            overflow: hidden;
            min-height: 120px;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
        }

        .upload-box:hover {
            border-color: var(--primary-color);
            background: #151515;
        }

        .upload-box i {
            font-size: 1.5rem;
            color: #555;
            margin-bottom: 8px;
        }

        .upload-box span {
            font-size: 0.8rem;
            color: #777;
        }

        .upload-box img {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: none;
        }

        .btn-submit {
            width: 100%;
            padding: 15px;
            background: var(--primary-color);
            color: white;
            border: none;
            border-radius: 12px;
            font-size: 1.1rem;
            font-weight: 800;
            cursor: pointer;
            margin-top: 30px;
            transition: 0.3s;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .btn-submit:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 25px rgba(255, 107, 0, 0.4);
        }

        .profile-upload-container {
            display: flex;
            justify-content: center;
            margin-bottom: 30px;
        }

        .profile-preview {
            width: 120px;
            height: 120px;
            border-radius: 50%;
            background: #222;
            border: 3px solid var(--primary-color);
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            cursor: pointer;
            position: relative;
        }

        .profile-preview img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: none;
        }

        .profile-preview i {
            font-size: 2.5rem;
            color: #444;
        }
    </style>
</head>

<body>
    <!-- Simple Header -->
    <header>
        <a href="{{ route('home') }}" style="text-decoration:none;">
            <div class="logo">MECH<span style="color:white;">TRADE</span></div>
        </a>
        <nav class="nav-links">
            <a href="{{ route('home') }}">Home</a>
            <a href="{{ route('login') }}" class="btn-primary" style="padding: 0.5rem 1.2rem;">Login</a>
        </nav>
    </header>

    <div class="reg-card">
        <div class="reg-header">
            <h1>Industrial <span style="color: var(--primary-color);">Registration</span></h1>
            <p>Select your node type to join the network</p>
        </div>

        <div class="account-selector">
            <div class="account-type active" onclick="switchAccountType(event, 'individual')">Individual</div>
            <div class="account-type" onclick="switchAccountType(event, 'company')">Company</div>
        </div>

        <form id="regForm" onsubmit="handleSubmit(event)">
            <input type="hidden" name="account_type" id="account_type" value="individual">

            <!-- Shared Profile Picture -->
            <div class="profile-upload-container">
                <div class="profile-preview" onclick="document.getElementById('profile_pic').click()">
                    <i class="fas fa-camera"></i>
                    <img id="profile_preview_img">
                </div>
                <input type="file" id="profile_pic" accept="image/*" style="display:none"
                    onchange="previewImage(this, 'profile_preview_img')">
            </div>

            <!-- Individual Fields -->
            <div id="individual-section" class="form-section active">
                <div class="grid-row">
                    <div class="input-group">
                        <label>Full Name</label>
                        <div class="input-wrapper">
                            <i class="fas fa-user"></i>
                            <input type="text" placeholder="John Doe" required>
                        </div>
                    </div>
                    <div class="input-group">
                        <label>NIC Number</label>
                        <div class="input-wrapper">
                            <i class="fas fa-id-card"></i>
                            <input type="text" placeholder="00000-0000000-0" required>
                        </div>
                    </div>
                </div>

                <div class="grid-row">
                    <div class="input-group">
                        <label>Phone Number</label>
                        <div class="input-wrapper">
                            <i class="fas fa-phone"></i>
                            <input type="tel" placeholder="+92 300 1234567" required>
                        </div>
                    </div>
                    <div class="input-group">
                        <label>Email Address</label>
                        <div class="input-wrapper">
                            <i class="fas fa-envelope"></i>
                            <input type="email" placeholder="john@example.com" required>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Company Fields -->
            <div id="company-section" class="form-section">
                <div class="grid-row">
                    <div class="input-group">
                        <label>Company Name</label>
                        <div class="input-wrapper">
                            <i class="fas fa-building"></i>
                            <input type="text" placeholder="Industrial Solutions Ltd.">
                        </div>
                    </div>
                    <div class="input-group">
                        <label>NTN Number</label>
                        <div class="input-wrapper">
                            <i class="fas fa-file-invoice"></i>
                            <input type="text" placeholder="1234567-8">
                        </div>
                    </div>
                </div>

                <div class="grid-row">
                    <div class="input-group">
                        <label>Company Email</label>
                        <div class="input-wrapper">
                            <i class="fas fa-envelope"></i>
                            <input type="email" placeholder="info@company.com">
                        </div>
                    </div>
                    <div class="input-group">
                        <label>Company Phone</label>
                        <div class="input-wrapper">
                            <i class="fas fa-phone"></i>
                            <input type="tel" placeholder="+92 21 1234567">
                        </div>
                    </div>
                </div>

                <div class="grid-row">
                    <div class="input-group">
                        <label>Authorized Person Name</label>
                        <div class="input-wrapper">
                            <i class="fas fa-user-tie"></i>
                            <input type="text" placeholder="Director Name">
                        </div>
                    </div>
                    <div class="input-group">
                        <label>NIC Number (Auth. Person)</label>
                        <div class="input-wrapper">
                            <i class="fas fa-id-card"></i>
                            <input type="text" placeholder="00000-0000000-0">
                        </div>
                    </div>
                </div>

                <div class="input-group">
                    <label>Personal Phone (Auth. Person)</label>
                    <div class="input-wrapper">
                        <i class="fas fa-mobile-alt"></i>
                        <input type="tel" placeholder="+92 300 1234567">
                    </div>
                </div>
            </div>

            <!-- Shared ID Documents -->
            <div class="input-group">
                <label>NIC Identity Documents (Front & Back)</label>
                <div class="upload-grid">
                    <div class="upload-box" onclick="document.getElementById('nic_front').click()">
                        <i class="fas fa-id-card"></i>
                        <span>NIC Front</span>
                        <img id="front_preview">
                    </div>
                    <div class="upload-box" onclick="document.getElementById('nic_back').click()">
                        <i class="fas fa-id-card"></i>
                        <span>NIC Back</span>
                        <img id="back_preview">
                    </div>
                </div>
                <input type="file" id="nic_front" accept="image/*" style="display:none"
                    onchange="previewImage(this, 'front_preview')">
                <input type="file" id="nic_back" accept="image/*" style="display:none"
                    onchange="previewImage(this, 'back_preview')">
            </div>

            <button type="submit" class="btn-submit">Initialize Account</button>
            <div style="text-align: center; margin-top: 20px; font-size: 0.9rem; color: #888;">
                Already have an industrial node? <a href="{{ route('login') }}" style="color: var(--primary-color); text-decoration: none; font-weight: 600;">Login Here</a>
            </div>
        </form>
    </div>

    <script>
        function switchAccountType(event, type) {
            // Update UI
            document.querySelectorAll('.account-type').forEach(el => el.classList.remove('active'));
            event.currentTarget.classList.add('active');

            // Update sections
            document.querySelectorAll('.form-section').forEach(el => el.classList.remove('active'));
            document.getElementById(type + '-section').classList.add('active');

            // Update hidden input
            document.getElementById('account_type').value = type;

            // Reset required attributes
            const individualInputs = document.querySelectorAll('#individual-section input');
            const companyInputs = document.querySelectorAll('#company-section input');

            if (type === 'individual') {
                individualInputs.forEach(input => input.required = true);
                companyInputs.forEach(input => input.required = false);
            } else {
                individualInputs.forEach(input => input.required = false);
                companyInputs.forEach(input => input.required = true);
            }
        }

        function previewImage(input, previewId) {
            const preview = document.getElementById(previewId);
            if (input.files && input.files[0]) {
                const reader = new FileReader();
                reader.onload = function (e) {
                    preview.src = e.target.result;
                    preview.style.display = 'block';
                    if (previewId === 'profile_preview_img') {
                        preview.parentElement.querySelector('i').style.display = 'none';
                    }
                }
                reader.readAsDataURL(input.files[0]);
            }
        }

        function handleSubmit(e) {
            e.preventDefault();

            // Simple validation for images
            const profile = document.getElementById('profile_pic').files.length;
            const front = document.getElementById('nic_front').files.length;
            const back = document.getElementById('nic_back').files.length;

            if (!profile || !front || !back) {
                alert('Please upload all required images (Profile, NIC Front, and NIC Back)');
                return;
            }

            // Success Animation/Redirect
            const btn = document.querySelector('.btn-submit');
            btn.innerHTML = '<i class="fas fa-sync fa-spin"></i> Processing...';
            btn.style.opacity = '0.7';
            btn.disabled = true;

            setTimeout(() => {
                window.location.href = "{{ route('dashboard') }}";
            }, 2000);
        }
    </script>
</body>

</html>